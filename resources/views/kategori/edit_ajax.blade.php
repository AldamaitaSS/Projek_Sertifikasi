{{-- Header --}}
<div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-white rounded-t-2xl flex-shrink-0">
    <div>
        <h3 class="text-lg font-bold text-gray-800">Edit Kategori</h3>
        <p class="text-xs text-gray-400 mt-0.5">Ubah data kategori</p>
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

            {{-- Nama Kategori --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Kode Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="kode_kategori" value="{{ $kategori->kode_kategori }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-kode_kategori"></p>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all"/>
                <p class="text-red-500 text-xs mt-1 hidden" id="err-edit-nama_kategori"></p>
            </div>

            {{-- Deskripsi --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat kategori (opsional)"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 resize-none transition-all">{{ $kategori->deskripsi }}</textarea>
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
(function initKategoriEdit() {

    function runEditScript() {

        $(document).off('click', '#btn-simpan-edit').on('click', '#btn-simpan-edit', function() {
            const form = document.getElementById('form-edit');
            const formData = new FormData(form);

            formData.append('_method', 'PUT');

            document.querySelectorAll('[id^=err-edit-]').forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });

            $('#alert-edit').html('');

            $.ajax({
                url: '/kategori/{{ $kategori->id_kategori }}/update_ajax',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },

                success: function(res) {
                    if (res.status) {
                        $('#alert-edit').html(`
                            <div class="mb-2 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"/>
                                </svg>
                                ${res.message}
                            </div>
                        `);

                        setTimeout(() => reloadTable(), 700);

                    } else {

                        if (res.msgField) {
                            Object.entries(res.msgField).forEach(([field, msgs]) => {
                                const el = document.getElementById('err-edit-' + field);
                                if (el) {
                                    el.textContent = msgs[0];
                                    el.classList.remove('hidden');
                                }
                            });
                        }

                        $('#alert-edit').html(`
                            <div class="mb-2 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                ${res.message}
                            </div>
                        `);
                    }
                },

                error: function(xhr) {
                    $('#alert-edit').html(`
                        <div class="mb-2 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                            Terjadi kesalahan: ${xhr.status} ${xhr.statusText}
                        </div>
                    `);
                }
            });
        });
    }

    if (typeof window.jQuery === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://code.jquery.com/jquery-3.7.0.min.js';
        script.onload = runEditScript;
        document.head.appendChild(script);
    } else {
        runEditScript();
    }

})();
</script>