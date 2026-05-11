<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KategoriModels;

class ProdukModels extends Model
{
    use HasFactory;
    protected $table = 'm_produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'satuan',
        'jumlah_stok',
        'minimum_stok',
        'harga_jual',
        'harga_beli',
        'berat',
        'gambar',
        'deskripsi',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriModels::class, 'id_kategori', 'id_kategori');
    }
}
