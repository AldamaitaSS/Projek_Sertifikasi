<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukModels;
use App\Models\KategoriModels;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = ProdukModels::with('kategori')->latest();

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori_id')) {
            $query->where('id_kategori', $request->kategori_id);
        }

        return view('dashboard', [
            'totalProduk'   => ProdukModels::count(),
            'totalKategori' => KategoriModels::count(),
            'stokMenipis'   => ProdukModels::where('jumlah_stok', '>', 0)->where('jumlah_stok', '<', 20)->count(),
            'stokHabis'     => ProdukModels::where('jumlah_stok', 0)->count(),
            'produk'        => $query->paginate(5),
            'kategoris'     => KategoriModels::all(),
            'search'        => $request->search,
            'kategori_id'   => $request->kategori_id,
        ]);
    }

    public function destroy($id)
    {
        $produk = ProdukModels::findOrFail($id);
        $produk->delete();
        return redirect('/dashboard')->with('success', 'Produk berhasil dihapus');
    }
}