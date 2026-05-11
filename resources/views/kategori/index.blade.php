@extends('layouts.app')

@section('content')
<div class="space-y-4">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kategori Barang</h1>
            <p class="text-gray-500 text-sm mt-0.5">Kelola kategori barang pada sistem</p>
        </div>

        <button onclick="modalAction('/kategori/create_ajax')"
            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-xl shadow transition flex items-center gap-2 text-sm font-medium">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kategori
        </button>
    </div>

    {{-- TABEL --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

        {{-- SEARCH --}}
        <form method="GET" action="/kategori" class="flex flex-col sm:flex-row gap-2 mb-4">
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>

                <input type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari nama atau kode kategori..."
                    class="w-full pl-8 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100"/>
            </div>

            <button type="submit"
                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition">
                Cari
            </button>

            @if(request('search'))
                <a href="/kategori"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg text-sm font-medium transition text-center">
                    Reset
                </a>
            @endif
        </form>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left bg-gray-50">
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Nama Kategori</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Jumlah Produk</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Dibuat</th>
                        <th class="py-2.5 px-3 font-semibold text-gray-600 text-xs">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategori as $i => $item)
                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="py-3 px-3 font-medium text-gray-800">
                            {{ $item->nama_kategori }}
                        </td>

                        <td class="py-3 px-3">
                            @if($item->produk_count > 0)
                                <span class="bg-green-100 text-green-600 px-2 py-0.5 rounded-full text-xs font-medium">
                                    {{ $item->produk_count }} produk
                                </span>
                            @else
                                <span class="bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full text-xs font-medium">
                                    kosong
                                </span>
                            @endif
                        </td>

                        <td class="py-3 px-3 text-gray-500 text-xs">
                            {{ $item->created_at->format('d M Y') }}
                        </td>

                        <td class="py-3 px-3">
                            <div class="flex items-center gap-1.5">

                                <button onclick="modalAction('/kategori/{{ $item->id_kategori }}/edit_ajax')"
                                    class="px-2.5 py-1 bg-yellow-50 hover:bg-yellow-100 text-yellow-600 rounded-lg text-xs font-medium transition">
                                    Edit
                                </button>

                                <button onclick="modalAction('/kategori/{{ $item->id_kategori }}/delete_ajax')"
                                    class="px-2.5 py-1 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-medium transition">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-gray-400">
                            Tidak ada kategori ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($kategori->hasPages())
        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $kategori->firstItem() }}–{{ $kategori->lastItem() }} dari {{ $kategori->total() }} kategori
            </p>

            <div>
                {{ $kategori->links() }}
            </div>
        </div>
        @endif

    </div>

    {{-- MODAL --}}
    <div id="modal-kategori" class="fixed inset-0 z-[99999] hidden items-center justify-center p-6">
        <div class="absolute inset-0 bg-gray-900/50" onclick="tutupModal()"></div>

        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-2xl z-10 flex flex-col" style="max-height: 85vh;">
            <div id="modal-content" class="overflow-hidden rounded-2xl"></div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
function modalAction(url) {
    $('#modal-content').html(`
        <div class="flex items-center justify-center p-12">
            <div class="w-8 h-8 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
    `);

    $('#modal-kategori').removeClass('hidden').addClass('flex');

    $.get(url, function(data) {
        $('#modal-content').html(data);
    }).fail(function() {
        $('#modal-content').html(`
            <div class="p-6 text-center text-red-500 text-sm">
                Gagal memuat konten
            </div>
        `);
    });
}

function tutupModal() {
    $('#modal-kategori').addClass('hidden').removeClass('flex');
    $('#modal-content').html('');
}

function reloadTable() {
    window.location.reload();
}
</script>
@endpush