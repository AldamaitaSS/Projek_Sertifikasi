@extends('layouts.app')

@section('content')
<div class="space-y-4">

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-0.5">Sistem stok opname frozen food</p>
        </div>

        <button type="button" onclick="modalAction('/produk/create_ajax')"
            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-xl shadow transition flex items-center gap-2 text-sm font-medium">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Barang
        </button>
    </div>

    {{-- CARD --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-medium">Total Produk</p>
                    <h2 class="text-2xl font-bold text-gray-800 mt-0.5">{{ $totalProduk }}</h2>
                </div>
                <div class="bg-blue-50 p-2.5 rounded-xl text-lg">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-medium">Total Kategori</p>
                    <h2 class="text-2xl font-bold text-blue-500 mt-0.5">{{ $totalKategori }}</h2>
                </div>
                <div class="bg-cyan-50 p-2.5 rounded-xl text-lg">🗂️</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-medium">Stok Menipis</p>
                    <p class="text-xs text-gray-400">kurang dari 20</p>
                    <h2 class="text-2xl font-bold text-yellow-500 mt-0.5">{{ $stokMenipis }}</h2>
                </div>
                <div class="bg-yellow-50 p-2.5 rounded-xl text-lg">⚠️</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-medium">Stok Habis</p>
                    <h2 class="text-2xl font-bold text-red-500 mt-0.5">{{ $stokHabis }}</h2>
                </div>
                <div class="bg-red-50 p-2.5 rounded-xl text-lg">❌</div>
            </div>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Daftar Produk</h2>
                <p class="text-gray-400 text-xs mt-0.5">Kelola stok frozen food</p>
            </div>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" action="/dashboard" class="flex flex-col sm:flex-row gap-2 mb-4">
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>

                <input type="text" name="search" value="{{ $search ?? '' }}"
                    placeholder="Cari nama produk..."
                    class="w-full pl-8 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100"/>
            </div>

            <select name="kategori_id"
                class="px-3 pr-8 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-400 bg-white">
                <option value="">Semua</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ ($kategori_id ?? '') == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition">
                Cari
            </button>

            @if(request('search') || request('kategori_id'))
                <a href="/dashboard"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg text-sm font-medium transition text-center">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left bg-gray-50">
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">No</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Nama Barang</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Kategori</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Stok</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Satuan</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Harga Jual</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($produk as $i => $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-3 text-gray-400 text-xs">{{ $produk->firstItem() + $i }}</td>
                        <td class="py-3 px-3 font-medium text-gray-800">{{ $item->nama_produk }}</td>
                        <td class="py-3 px-3 text-gray-500">{{ $item->kategori->nama_kategori ?? '-' }}</td>

                        <td class="py-3 px-3">
                            @if($item->jumlah_stok == 0)
                                <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-xs font-medium">Habis</span>
                            @elseif($item->jumlah_stok < 20)
                                <span class="bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded-full text-xs font-medium">
                                    Menipis ({{ $item->jumlah_stok }})
                                </span>
                            @else
                                <span class="bg-green-100 text-green-600 px-2 py-0.5 rounded-full text-xs font-medium">
                                    Aman ({{ $item->jumlah_stok }})
                                </span>
                            @endif
                        </td>

                        <td class="py-3 px-3 text-gray-500">{{ $item->satuan }}</td>
                        <td class="py-3 px-3 text-gray-600">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>

                        <td class="py-3 px-3">
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="modalAction('/produk/{{ $item->id_produk }}/show_ajax')"
                                    class="px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg text-xs font-medium transition">
                                    Detail
                                </button>

                                <button type="button" onclick="modalAction('/produk/{{ $item->id_produk }}/edit_ajax')"
                                    class="px-2.5 py-1 bg-yellow-50 hover:bg-yellow-100 text-yellow-600 rounded-lg text-xs font-medium transition">
                                    Edit
                                </button>

                                <button type="button" onclick="modalAction('/produk/{{ $item->id_produk }}/delete_ajax')"
                                    class="px-2.5 py-1 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-medium transition">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-gray-400">
                            Tidak ada produk ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($produk->hasPages())
            <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-400">
                    Menampilkan {{ $produk->firstItem() }}–{{ $produk->lastItem() }}
                    dari {{ $produk->total() }} produk
                </p>

                <div class="flex items-center gap-1">

                    {{-- Prev --}}
                    @if($produk->onFirstPage())
                        <span class="px-3 py-1.5 text-xs text-gray-300 border border-gray-200 rounded-lg cursor-not-allowed">
                            Prev
                        </span>
                    @else
                        <a href="{{ $produk->previousPageUrl() }}"
                            class="px-3 py-1.5 text-xs text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            Prev
                        </a>
                    @endif

                    {{-- Nomor halaman --}}
                    @php
                        $current = $produk->currentPage();
                        $last = $produk->lastPage();

                        $start = max($current - 1, 1);
                        $end = min($current + 1, $last);

                        if ($current <= 2) {
                            $end = min(3, $last);
                        }

                        if ($current >= $last - 1) {
                            $start = max($last - 2, 1);
                        }
                    @endphp

                    {{-- Halaman pertama --}}
                    @if($start > 1)
                        <a href="{{ $produk->url(1) }}"
                            class="px-3 py-1.5 text-xs text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            1
                        </a>

                        @if($start > 2)
                            <span class="px-2 text-gray-400 text-xs">...</span>
                        @endif
                    @endif

                    {{-- Halaman tengah --}}
                    @for($i = $start; $i <= $end; $i++)
                        @if($i == $current)
                            <span class="px-3 py-1.5 text-xs text-white rounded-lg"
                                style="background: linear-gradient(135deg, #1e3a5f, #2563eb);">
                                {{ $i }}
                            </span>
                        @else
                            <a href="{{ $produk->url($i) }}"
                                class="px-3 py-1.5 text-xs text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                {{ $i }}
                            </a>
                        @endif
                    @endfor

                    {{-- Halaman terakhir --}}
                    @if($end < $last)
                        @if($end < $last - 1)
                            <span class="px-2 text-gray-400 text-xs">...</span>
                        @endif

                        <a href="{{ $produk->url($last) }}"
                            class="px-3 py-1.5 text-xs text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            {{ $last }}
                        </a>
                    @endif

                    {{-- Next --}}
                    @if($produk->hasMorePages())
                        <a href="{{ $produk->nextPageUrl() }}"
                            class="px-3 py-1.5 text-xs text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            Next
                        </a>
                    @else
                        <span class="px-3 py-1.5 text-xs text-gray-300 border border-gray-200 rounded-lg cursor-not-allowed">
                            Next
                        </span>
                    @endif

                </div>
            </div>
        @endif

    </div>

    {{-- Modal AJAX --}}
    <div id="modal-produk" class="fixed inset-0 z-[99999] hidden items-center justify-center p-6">
        <div class="absolute inset-0 bg-gray-900/50" onclick="tutupModal()"></div>

        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-2xl z-10 flex flex-col" style="max-height: 85vh;">
            <div id="modal-content" class="flex flex-col overflow-hidden rounded-2xl"></div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function modalAction(url) {
    $('#modal-content').html(`
        <div class="flex items-center justify-center p-12">
            <div class="w-8 h-8 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
    `);

    $('#modal-produk').removeClass('hidden').addClass('flex');

    $.get(url, function(data) {
        $('#modal-content').html(data);
    }).fail(function() {
        $('#modal-content').html(`
            <div class="p-6 text-center text-red-500 text-sm">
                Gagal memuat konten. Coba lagi.
            </div>
        `);
    });
}

function tutupModal() {
    $('#modal-produk').addClass('hidden').removeClass('flex');
    $('#modal-content').html('');
}

function reloadTable() {
    tutupModal();
    window.location.reload();
}
</script>
@endpush