<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriModels extends Model
{
    use HasFactory;

    protected $table = 'm_kategori';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'deskripsi',
    ];

    public function produk()
    {
        return $this->hasMany(ProdukModels::class, 'id_kategori', 'id_kategori');
    }
}