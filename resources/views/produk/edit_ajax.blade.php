{{-- Header --}}
<div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-white rounded-t-2xl flex-shrink-0">
    <div>
        <h3 class="text-lg font-bold text-gray-800">Edit Produk</h3>
        <p class="text-xs text-gray-400 mt-0.5">Ubah data produk</p>
    </div>
    <button onclick="tutupModal()"
        class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

{{-- Alert --}}
<div id="alert-edit" class="px-6 pt-4 flex-shrink-0"></div>

{{-- Body --}}
<div class="px-6 py-4 overflow-y-auto flex-1">
    <form id="form-edit" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Nama Produk --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Produk <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-nama_produk"></p>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select name="id_kategori"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white transition-all">
                    <option value="">Pilih Kategori</option>
                    @foreach(\App\Models\KategoriModels::all() as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ $produk->id_kategori == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-id_kategori"></p>
            </div>

            {{-- Satuan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Satuan <span class="text-red-500">*</span>
                </label>
                <select name="satuan"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white transition-all">
                    <option value="">Pilih Satuan</option>
                    <option value="pcs" {{ $produk->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                    <option value="kg" {{ $produk->satuan == 'kg' ? 'selected' : '' }}>kg</option>
                    <option value="box" {{ $produk->satuan == 'box' ? 'selected' : '' }}>box</option>
                    <option value="pack" {{ $produk->satuan == 'pack' ? 'selected' : '' }}>pack</option>
                </select>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-satuan"></p>
            </div>

            {{-- Jumlah Stok --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Jumlah Stok <span class="text-red-500">*</span>
                </label>
                <input type="number" name="jumlah_stok" value="{{ $produk->jumlah_stok }}" min="0"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-jumlah_stok"></p>
            </div>

            {{-- Minimum Stok --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Minimum Stok <span class="text-red-500">*</span>
                </label>
                <input type="number" name="minimum_stok" value="{{ $produk->minimum_stok }}" min="0"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-minimum_stok"></p>
            </div>

            {{-- Harga Jual --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Harga Jual <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                    <input type="number" name="harga_jual" value="{{ $produk->harga_jual }}" min="0"
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                </div>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-harga_jual"></p>
            </div>

            {{-- Harga Beli --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Harga Beli <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                    <input type="number" name="harga_beli" value="{{ $produk->harga_beli }}" min="0"
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                </div>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-harga_beli"></p>
            </div>

            {{-- Berat --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Berat <span class="text-red-500">*</span>
                </label>
                <input type="text" name="berat" value="{{ $produk->berat }}" placeholder="Contoh: 500g, 1kg"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-berat"></p>
            </div>

            {{-- Foto Produk --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Produk</label>
                @if($produk->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('storage/gambar/' . $produk->gambar) }}"
                            id="preview-edit" alt="Foto saat ini"
                            class="max-h-32 rounded-xl object-cover shadow-sm"/>
                        <p class="text-xs text-gray-400 mt-1">Foto saat ini. Upload baru untuk mengganti.</p>
                    </div>
                @else
                    <img id="preview-edit" src="" alt="" class="hidden max-h-32 rounded-xl object-cover mb-3"/>
                @endif
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center hover:border-blue-300 hover:bg-blue-50/30 transition-all cursor-pointer"
                    onclick="document.getElementById('input-gambar-edit').click()">
                    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-600">Klik untuk ganti foto</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, JPEG, PNG — Maks 10MB</p>
                </div>
                <input type="file" id="input-gambar-edit" name="gambar" accept="image/*"
                    class="hidden" onchange="previewEditFoto(this)"/>
            </div>

            {{-- Deskripsi --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat produk (opsional)"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 resize-none transition-all">{{ $produk->deskripsi }}</textarea>
            </div>

        </div>
    </form>
</div>

{{-- Footer --}}
<div class="px-6 py-4 border-t border-gray-100 bg-white rounded-b-2xl flex-shrink-0">
    <div class="flex gap-3">
        <button type="button" onclick="tutupModal()"
            class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition">
            Batal
        </button>
        <button type="button" id="btn-simpan-edit"
            class="flex-1 px-4 py-2.5 text-white rounded-xl text-sm font-medium transition"
            style="background: linear-gradient(135deg, #d97706, #f59e0b);">
            Simpan Perubahan
        </button>
    </div>
</div>

<script>
function previewEditFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview-edit');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

$(document).on('click', '#btn-simpan-edit', function() {
    const form = document.getElementById('form-edit');
    const formData = new FormData(form);

    // Tambahkan _method PUT untuk Laravel
    formData.append('_method', 'PUT');

    document.querySelectorAll('[id^=err-edit-]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });

    $.ajax({
        url: '/produk/{{ $produk->id_produk }}/update_ajax',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            if (res.status) {
                document.getElementById('alert-edit').innerHTML = `
                    <div class="mb-2 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        ${res.message}
                    </div>`;
                setTimeout(() => reloadTable(), 1000);
            } else {
                if (res.msgField) {
                    Object.entries(res.msgField).forEach(([field, msgs]) => {
                        const el = document.getElementById('err-edit-' + field);
                        if (el) { el.textContent = msgs[0]; el.classList.remove('hidden'); }
                    });
                }
                document.getElementById('alert-edit').innerHTML = `
                    <div class="mb-2 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        ${res.message}
                    </div>`;
            }
        },
        error: function(xhr) {
            document.getElementById('alert-edit').innerHTML = `
                <div class="mb-2 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    Terjadi kesalahan: ${xhr.status} ${xhr.statusText}
                </div>`;
        }
    });
});
</script>