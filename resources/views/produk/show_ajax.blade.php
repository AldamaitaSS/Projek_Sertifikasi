{{-- Hero Gambar --}}
<div class="relative w-full" style="height: 220px; background: #f8f8f8; flex-shrink: 0;">
    @if($produk->gambar)
        <img src="{{ asset('storage/gambar/' . $produk->gambar) }}?v={{ $produk->updated_at?->timestamp }}"
            alt="{{ $produk->nama_produk }}"
            class="w-full h-full object-cover"/>
    @else
        <div class="w-full h-full flex flex-col items-center justify-center bg-gray-100">
            <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-xs text-gray-400">Tidak ada foto</p>
        </div>
    @endif

    {{-- Overlay gradient bawah --}}
    <div class="absolute inset-0" style="background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.55) 100%);"></div>

    {{-- Tombol tutup di atas gambar --}}
    <button onclick="tutupModal()"
        class="absolute top-3 right-3 w-8 h-8 flex items-center justify-center rounded-full bg-black bg-opacity-40 text-white hover:bg-opacity-60 transition">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    {{-- Nama & Kategori di atas gradient --}}
    <div class="absolute bottom-0 left-0 right-0 px-5 pb-4">
        <h2 class="text-white font-bold text-lg leading-tight">{{ $produk->nama_produk }}</h2>
        <div class="flex items-center gap-2 mt-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white backdrop-blur-sm">
                {{ $produk->kategori->nama_kategori ?? '-' }}
            </span>
            @if($produk->jumlah_stok == 0)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500 bg-opacity-90 text-white">Stok Habis</span>
            @elseif($produk->jumlah_stok < 20)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500 bg-opacity-90 text-white">Stok Menipis</span>
            @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500 bg-opacity-90 text-white">Stok Aman</span>
            @endif
        </div>
    </div>
</div>

{{-- Body Detail --}}
<div class="px-5 py-4 overflow-y-auto flex-1">

    {{-- Data Grid --}}
    <div class="grid grid-cols-2 gap-3 mb-4">
        <div class="bg-gray-50 rounded-xl px-4 py-3">
            <p class="text-xs text-gray-400 mb-0.5">Jumlah Stok</p>
            <p class="text-sm font-semibold text-gray-800">{{ $produk->jumlah_stok }} <span class="font-normal text-gray-500">{{ $produk->satuan }}</span></p>
        </div>
        <div class="bg-gray-50 rounded-xl px-4 py-3">
            <p class="text-xs text-gray-400 mb-0.5">Minimum Stok</p>
            <p class="text-sm font-semibold text-gray-800">{{ $produk->minimum_stok }} <span class="font-normal text-gray-500">{{ $produk->satuan }}</span></p>
        </div>
        <div class="rounded-xl px-4 py-3" style="background: #eff6ff;">
            <p class="text-xs mb-0.5" style="color: #93c5fd;">Harga Jual</p>
            <p class="text-sm font-semibold" style="color: #1d4ed8;">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl px-4 py-3">
            <p class="text-xs text-gray-400 mb-0.5">Harga Beli</p>
            <p class="text-sm font-semibold text-gray-800">Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl px-4 py-3">
            <p class="text-xs text-gray-400 mb-0.5">Satuan</p>
            <p class="text-sm font-semibold text-gray-800">{{ $produk->satuan }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl px-4 py-3">
            <p class="text-xs text-gray-400 mb-0.5">Berat</p>
            <p class="text-sm font-semibold text-gray-800">{{ $produk->berat }}</p>
        </div>
    </div>

    {{-- Deskripsi --}}
    @if($produk->deskripsi)
        <div class="bg-gray-50 rounded-xl px-4 py-3">
            <p class="text-xs text-gray-400 mb-1">Deskripsi</p>
            <p class="text-sm text-gray-700 leading-relaxed">{{ $produk->deskripsi }}</p>
        </div>
    @endif

</div>

{{-- Footer --}}
<div class="px-5 py-4 border-t border-gray-100 bg-white rounded-b-2xl flex-shrink-0">
    <div class="flex gap-3">
        <button type="button" onclick="tutupModal()"
            class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition">
            Tutup
        </button>
    </div>
</div>