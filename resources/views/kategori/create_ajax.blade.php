{{-- Header --}}
<div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-white rounded-t-2xl flex-shrink-0">
    <div>
        <h3 class="text-lg font-bold text-gray-800">Tambah Kategori</h3>
        <p class="text-xs text-gray-400 mt-0.5">Isi semua field yang diperlukan</p>
    </div>
    <button onclick="tutupModal()"
        class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

{{-- Alert --}}
<div id="alert-tambah" class="px-6 pt-4 flex-shrink-0"></div>

{{-- Body scroll --}}
<div class="px-6 py-4 overflow-y-auto flex-1">
    <form id="form-tambah" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Kode Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="kode_kategori" placeholder="Masukkan kode kategori"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-kode_kategori"></p>
            </div>

            {{-- Nama Kategori --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_kategori" placeholder="Masukkan nama kategori"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-nama_kategori"></p>
            </div>

            {{-- Deskripsi --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat kategori (opsional)"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 resize-none transition-all"></textarea>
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
       <button type="button" id="btn-simpan"
            class="flex-1 px-4 py-2.5 text-white rounded-xl text-sm font-medium transition"
            style="background: linear-gradient(135deg, #1e3a5f, #2563eb);">
            Simpan Kategori
        </button>
    </div>
</div>

<script>
function previewGambar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-gambar').src = e.target.result;
            document.getElementById('preview-gambar').classList.remove('hidden');
            document.getElementById('placeholder-gambar').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

$(document).on('click', '#btn-simpan', function() {
    const form = document.getElementById('form-tambah');
    const formData = new FormData(form);

    document.querySelectorAll('[id^=err-]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });

    $.ajax({
        url: '/kategori/ajax',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            if (res.status) {
                document.getElementById('alert-tambah').innerHTML = `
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
                        const el = document.getElementById('err-' + field);
                        if (el) { el.textContent = msgs[0]; el.classList.remove('hidden'); }
                    });
                }
                document.getElementById('alert-tambah').innerHTML = `
                    <div class="mb-2 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        ${res.message}
                    </div>`;
            }
        },
        error: function(xhr) {
            document.getElementById('alert-tambah').innerHTML = `
                <div class="mb-2 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    Terjadi kesalahan: ${xhr.status} ${xhr.statusText}
                </div>`;
        }
    });
});
</script>