<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use App\Models\ProdukModels;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ProdukController extends Controller
{
    public function index()
    {
        $breadcrumb = (object) [
            'title' => 'Produk',
            'list' => ['Home', 'Produk']
        ];
        
        $page = (object) [
            'title' => 'Produk',
        ];
     
        $activeMenu = 'produk'; 
     
        return view('produk.index', [
            'breadcrumb' => $breadcrumb,
            'page' => $page,
            'activeMenu' => $activeMenu
        ]);
    }

    public function list(Request $request){
        $produk = ProdukModels::all();
        return DataTables::of($produk)
            
            ->addIndexColumn()
            ->addColumn('aksi', function ($produk) {  // menambahkan kolom aksi 
                $btn  = '<button onclick="modalAction(\''.url('/produk/' . $produk->id_produk . '/show_ajax').'\')" class="btn btn-info btn-sm">Detail</button> '; 
                $btn .= '<button onclick="modalAction(\''.url('/produk/' . $produk->id_produk . '/edit_ajax').'\')" class="btn btn-warning btn-sm">Edit</button> '; 
                $btn .= '<button onclick="modalAction(\''.url('/produk/' . $produk->id_produk . '/delete_ajax').'\')"  class="btn btn-danger btn-sm">Hapus</button> ';
                return $btn;
            })
            ->rawColumns(['aksi']) // memberitahu bahwa kolom aksi adalah html 
            ->make(true);
    }

    public function create_ajax()
    {
        $data = [
            'produk' => ProdukModels::all(),
        ];
            
        return view('produk.create_ajax', $data);
    }

    public function store_ajax(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $rules = [
                'id_kategori' => 'required|exists:m_kategori,id_kategori',
                'nama_produk' => 'required|string|max:255',
                'satuan' => 'required|string|max:50',
                'jumlah_stok' => 'required|integer',
                'minimum_stok' => 'required|integer',
                'harga_jual' => 'required|integer',
                'harga_beli' => 'required|integer',
                'berat' => 'required|string|max:50',
                'gambar' => 'required|file|mimes:jpg,jpeg,png|max:10240',
                'deskripsi' => 'nullable|string|max:255',
            ];
    
            $validator = Validator::make($request->all(), $rules);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal.',
                    'msgField' => $validator->errors()
                ]);
            }
    
            try {
                DB::beginTransaction();
    
                // Handle file upload
                $gambar = null;

                if ($request->hasFile('gambar')) {
                    $file = $request->file('gambar');

                    $extension = $file->getClientOriginalExtension();

                    $fileName = time() . '_' . Str::slug(
                        pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                    ) . '.' . $extension;

                    $file->storeAs('gambar', $fileName, 'public');

                    $gambar = $fileName;
                }
                ProdukModels::create([
                    'id_kategori' => $request->id_kategori,
                    'nama_produk' => $request->nama_produk,
                    'satuan' => $request->satuan,
                    'jumlah_stok' => $request->jumlah_stok,
                    'minimum_stok' => $request->minimum_stok,
                    'harga_jual' => $request->harga_jual,
                    'harga_beli' => $request->harga_beli,
                    'berat' => $request->berat,
                    'gambar' => $gambar,
                    'deskripsi' => $request->deskripsi,
                ]);
    
                DB::commit();
                
                return response()->json([
                    'status' => true,
                    'message' => 'Produk berhasil disimpan.'
                ]);
    
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal menyimpan produk: ' . $e->getMessage()
                ]);
                
            }
        }
    
        return redirect('/');
    }
    
    public function show_ajax($id)
    {
        $produk = ProdukModels::findOrFail($id);
        return view('produk.show_ajax', compact('produk'));
    }
    public function edit_ajax($id)
    {
        $produk = ProdukModels::findOrFail($id);
        return view('produk.edit_ajax', compact('produk'));
    }

    public function update_ajax(Request $request, $id)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $produk = ProdukModels::findOrFail($id);
    
            $rules = [
                'id_kategori' => 'required|exists:m_kategori,id_kategori',
                'nama_produk' => 'required|string|max:255',
                'satuan' => 'required|string|max:50',
                'jumlah_stok' => 'required|integer',
                'minimum_stok' => 'required|integer',
                'harga_jual' => 'required|integer',
                'harga_beli' => 'required|integer',
                'berat' => 'required|string|max:50',
                'gambar' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
                'deskripsi' => 'nullable|string|max:255',
            ];
    
            $validator = Validator::make($request->all(), $rules);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal.',
                    'msgField' => $validator->errors()
                ]);
            }
    
            try {
                DB::beginTransaction();
    
                // Handle file upload if there's new file
                if ($request->hasFile('gambar')) {

                    if ($produk->gambar && Storage::disk('public')->exists('gambar/' . $produk->gambar)) {
                        Storage::disk('public')->delete('gambar/' . $produk->gambar);
                    }

                    $file = $request->file('gambar');
                    $extension = $file->getClientOriginalExtension();

                    $fileName = time() . '_' .
                        Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                        . '.' . $extension;

                    $file->storeAs('gambar', $fileName, 'public');

                    $produk->gambar = $fileName;
                }

                $produk->id_kategori = $request->id_kategori;
                $produk->nama_produk = $request->nama_produk;
                $produk->satuan = $request->satuan;
                $produk->jumlah_stok = $request->jumlah_stok;
                $produk->minimum_stok = $request->minimum_stok;
                $produk->harga_jual = $request->harga_jual;
                $produk->harga_beli = $request->harga_beli;
                $produk->berat = $request->berat;
                $produk->deskripsi = $request->deskripsi;
                $produk->save();
    
                DB::commit();
                
                return response()->json([
                    'status' => true,
                    'message' => 'Data berhasil diperbarui.'
                ]);
    
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal memperbarui data: ' . $e->getMessage()
                ]);
            }
        }
        return redirect('/');
    }

    public function confirm_ajax($id)
    {
        $produk = ProdukModels::findOrFail($id);
        return view('produk.confirm_ajax', compact('produk'));
    }

    public function delete_ajax(Request $request, $id)
    {
        if ($request->ajax() || $request->wantsJson()) {
            try {
                DB::beginTransaction();
                
                $produk = ProdukModels::findOrFail($id);
                
                if ($produk->gambar) {
                    Storage::delete('public/gambar/' . $produk->gambar);
                }
                
                $produk->delete();
                
                DB::commit();
                
                return response()->json([
                    'status' => true,
                    'message' => 'Data berhasil dihapus'
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal menghapus data: ' . $e->getMessage()
                ]);
            }
        }
    }
}
