<?php

namespace App\Http\Controllers;

use App\Models\KategoriModels;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $query = KategoriModels::withCount('produk');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('nama_kategori', 'like', "%{$search}%");
        });
    }

    $kategori = $query
        ->latest('id_kategori')
        ->paginate(8)
        ->withQueryString();

    return view('kategori.index', compact(
        'kategori',
        'search'
    ));
}

    public function list(Request $request)
    {
        $kategori = KategoriModels::withCount('barang')
            ->select(
                'id_kategori',
                'kode_kategori',
                'nama_kategori',
                'deskripsi'
            );

        return DataTables::of($kategori)
            ->addIndexColumn()

            ->addColumn('jumlah_barang', function ($kategori) {
                return '<span class="badge badge-primary">' . $kategori->barang_count . ' barang</span>';
            })

            ->addColumn('aksi', function ($kategori) {
                $btn  = '<button onclick="modalAction(\'' . url('/kategori/' . $kategori->id_kategori . '/show_ajax') . '\')" class="btn btn-light btn-sm border mr-1">Detail</button>';
                $btn .= '<button onclick="modalAction(\'' . url('/kategori/' . $kategori->id_kategori . '/edit_ajax') . '\')" class="btn btn-warning btn-sm mr-1">Edit</button>';
                $btn .= '<button onclick="modalAction(\'' . url('/kategori/' . $kategori->id_kategori . '/confirm_ajax') . '\')" class="btn btn-danger btn-sm">Hapus</button>';
                return $btn;
            })

            ->rawColumns(['jumlah_barang', 'aksi'])
            ->make(true);
    }

    public function create_ajax()
    {
        return view('kategori.create_ajax');
    }

    public function store_ajax(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {

            $rules = [
                'kode_kategori' => 'required|string|max:10|unique:m_kategori,kode_kategori',
                'nama_kategori' => 'required|string|max:100',
                'deskripsi' => 'nullable|string|max:255'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal',
                    'msgField' => $validator->errors()
                ]);
            }

            KategoriModels::create($request->all());

            return response()->json([
                'status' => true,
                'message' => 'Kategori berhasil disimpan'
            ]);
        }

        return redirect('/');
    }

    public function show_ajax($id)
    {
        $kategori = KategoriModels::withCount('barang')->find($id);

        return view('kategori.show_ajax', compact('kategori'));
    }

    public function edit_ajax($id)
    {
        $kategori = KategoriModels::find($id);

        return view('kategori.edit_ajax', compact('kategori'));
    }

    public function update_ajax(Request $request, $id)
    {
        if ($request->ajax() || $request->wantsJson()) {

            $rules = [
                'kode_kategori' => 'required|max:10|unique:m_kategori,kode_kategori,' . $id . ',id_kategori',
                'nama_kategori' => 'required|max:100',
                'deskripsi' => 'nullable|string|max:255'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal',
                    'msgField' => $validator->errors()
                ]);
            }

            $kategori = KategoriModels::find($id);

            if (!$kategori) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }

            $kategori->update($request->all());

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil diupdate'
            ]);
        }

        return redirect('/');
    }

    public function confirm_ajax($id)
    {
        $kategori = KategoriModels::find($id);

        return view('kategori.confirm_ajax', compact('kategori'));
    }

    public function delete_ajax(Request $request, $id)
    {
        if ($request->ajax() || $request->wantsJson()) {

            $kategori = KategoriModels::find($id);

            if (!$kategori) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }

            $kategori->delete();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        }

        return redirect('/');
    }
}