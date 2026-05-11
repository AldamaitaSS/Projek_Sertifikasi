@extends('layouts.app')

@section('content')
<div class="space-y-4">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Bantuan</h1>
        <p class="text-gray-500 text-sm mt-0.5">Panduan penggunaan aplikasi stok frozen food</p>
    </div>

    {{-- Konten bantuan --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">

        {{-- Card 1 --}}
        <div class="border border-gray-100 rounded-xl p-4">
            <h2 class="text-sm font-semibold text-gray-800 mb-3">
                Cara menambah barang baru
            </h2>

            <div class="space-y-2 text-sm text-gray-600">
                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-blue-50 text-blue-600 text-xs font-semibold">1</span>
                    <p>Buka halaman <b>Dashboard</b>, lalu klik tombol <b>Tambah Barang</b> di bagian kanan atas.</p>
                </div>

                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-blue-50 text-blue-600 text-xs font-semibold">2</span>
                    <p>Unggah foto barang (opsional), isi formulir: nama, kategori, satuan, jumlah stok, harga, dan lainnya.</p>
                </div>

                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-blue-50 text-blue-600 text-xs font-semibold">3</span>
                    <p>Klik <b>Simpan Barang</b>. Barang akan muncul di daftar dashboard.</p>
                </div>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="border border-gray-100 rounded-xl p-4">
            <h2 class="text-sm font-semibold text-gray-800 mb-3">
                Cara memperbarui stok barang
            </h2>

            <div class="space-y-2 text-sm text-gray-600">
                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-yellow-50 text-yellow-600 text-xs font-semibold">1</span>
                    <p>temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</p>
                </div>

                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-yellow-50 text-yellow-600 text-xs font-semibold">2</span>
                    <p>Klik tombol <b>Edit</b> pada baris barang tersebut.</p>
                </div>

                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-yellow-50 text-yellow-600 text-xs font-semibold">3</span>
                    <p>Ubah nilai stok sesuai kondisi terbaru, lalu klik <b>Simpan Perubahan</b>.</p>
                </div>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="border border-gray-100 rounded-xl p-4">
            <h2 class="text-sm font-semibold text-gray-800 mb-3">
                Cara mengelola kategori
            </h2>

            <div class="space-y-2 text-sm text-gray-600">
                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-green-50 text-green-600 text-xs font-semibold">1</span>
                    <p>Buka menu <b>Kategori</b> melalui navigasi utama.</p>
                </div>

                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-green-50 text-green-600 text-xs font-semibold">2</span>
                    <p>Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</p>
                </div>

                <div class="flex gap-3">
                    <span class="w-5 h-5 flex items-center justify-center rounded bg-green-50 text-green-600 text-xs font-semibold">3</span>
                    <p>Menghapus kategori tidak akan menghapus data barang. Produk hanya tidak lagi memiliki kategori.</p>
                </div>
            </div>
        </div>

        {{-- Catatan --}}
        <div class="bg-gray-50 border border-gray-100 rounded-xl px-4 py-3">
            <div class="flex gap-3 items-start">
                <div class="w-5 h-5 mt-0.5 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold">
                    i
                </div>

                <p class="text-sm text-gray-600 leading-relaxed">
                    Satuan barang dapat disesuaikan dengan kebutuhan, misalnya
                    <span class="font-medium text-gray-800">pcs</span>,
                    <span class="font-medium text-gray-800">pack</span>,
                    <span class="font-medium text-gray-800">box</span>,
                    <span class="font-medium text-gray-800">kg</span>,
                    <span class="font-medium text-gray-800">liter</span>,
                    dan lainnya.
                </p>
            </div>
        </div>
    </div>

    {{-- Informasi pengguna --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="mb-4">
            <h2 class="text-base font-semibold text-gray-800">Informasi Pengembang</h2>
            <p class="text-sm text-gray-500 mt-0.5">Data diri pembuat aplikasi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

            <div class="border border-gray-100 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Nama</p>
                <p class="font-medium text-gray-800">Aldamaita Salwa Salsabila</p>
            </div>

            <div class="border border-gray-100 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">NIM</p>
                <p class="font-medium text-gray-800">2241760050</p>
            </div>

            <div class="border border-gray-100 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Kelas</p>
                <p class="font-medium text-gray-800">SIB 4C</p>
            </div>

            <div class="border border-gray-100 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Alamat</p>
                <p class="font-medium text-gray-800">Kranggan Gang 1A Blok D, Mojokerto</p>
            </div>

            <div class="border border-gray-100 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Nomor Telepon</p>
                <p class="font-medium text-gray-800">0895622635237</p>
            </div>

            <div class="border border-gray-100 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Email</p>
                <p class="font-medium text-gray-800">aldamaitasalwasal@example.com</p>
            </div>

        </div>
    </div>

</div>
@endsection