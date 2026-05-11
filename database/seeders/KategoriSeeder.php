<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{

    public function run(): void
    {
        $data =[
            [
                'kode_kategori' => 'K001',
                'nama_kategori' => 'Ayam',
                'deskripsi' => 'Kategori untuk produk ayam dan produk olahan dari ayam.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kategori' => 'K002',
                'nama_kategori' => 'Seafood',
                'deskripsi' => 'Kategori untuk produk seafood seperti ikan, udang, dan krustasea.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kategori' => 'K003',
                'nama_kategori' => 'Sapi',
                'deskripsi' => 'Kategori untuk produk daging sapi dan produk olahan dari sapi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kategori' => 'K004',
                'nama_kategori' => 'Siap Saji',
                'deskripsi' => 'Kategori untuk produk yang siap untuk disajikan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kategori' => 'K005',
                'nama_kategori' => 'Sayuran',
                'deskripsi' => 'Kategori untuk produk sayuran segar.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('m_kategori')->insert($data);
    }
}
