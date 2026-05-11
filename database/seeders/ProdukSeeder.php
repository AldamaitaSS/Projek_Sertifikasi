<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data =[
            [
                'id_kategori'  => 1,
                'nama_produk'  => 'Ayam Nugget Crispy',
                'satuan'       => 'pcs',
                'jumlah_stok'  => 120,
                'minimum_stok' => 20,
                'harga_jual'   => 35000,
                'harga_beli'   => 28000,
                'berat'        => '500g',
                'gambar'       => null,
                'deskripsi'    => 'Nugget ayam crispy terbuat dari 100% daging ayam segar.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'id_kategori'  => 1,
                'nama_produk'  => 'Sosis Sapi Premium',
                'satuan'       => 'pack',
                'jumlah_stok'  => 85,
                'minimum_stok' => 15,
                'harga_jual'   => 28000,
                'harga_beli'   => 22000,
                'berat'        => '375g',
                'gambar'       => null,
                'deskripsi'    => 'Sosis sapi premium dengan kandungan daging sapi pilihan.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'id_kategori'  => 2,
                'nama_produk'  => 'Udang Kupas Beku',
                'satuan'       => 'kg',
                'jumlah_stok'  => 15,
                'minimum_stok' => 10,
                'harga_jual'   => 85000,
                'harga_beli'   => 70000,
                'berat'        => '1kg',
                'gambar'       => null,
                'deskripsi'    => 'Udang segar kupas beku, siap masak tanpa pengawet.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'id_kategori'  => 2,
                'nama_produk'  => 'Cumi Beku Segar',
                'satuan'       => 'kg',
                'jumlah_stok'  => 0,
                'minimum_stok' => 10,
                'harga_jual'   => 65000,
                'harga_beli'   => 52000,
                'berat'        => '1kg',
                'gambar'       => null,
                'deskripsi'    => 'Cumi-cumi segar beku tanpa bahan pengawet.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'id_kategori'  => 3,
                'nama_produk'  => 'Dimsum Ayam Jamur',
                'satuan'       => 'box',
                'jumlah_stok'  => 8,
                'minimum_stok' => 10,
                'harga_jual'   => 45000,
                'harga_beli'   => 36000,
                'berat'        => '300g',
                'gambar'       => null,
                'deskripsi'    => 'Dimsum ayam jamur isi 10 pcs, cocok untuk sarapan keluarga.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'id_kategori'  => 3,
                'nama_produk'  => 'Bakso Sapi Jumbo',
                'satuan'       => 'pack',
                'jumlah_stok'  => 60,
                'minimum_stok' => 20,
                'harga_jual'   => 32000,
                'harga_beli'   => 25000,
                'berat'        => '500g',
                'gambar'       => null,
                'deskripsi'    => 'Bakso sapi jumbo kenyal dari daging sapi pilihan.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ];
        DB::table('m_produk')->insert($data);
    }
}
