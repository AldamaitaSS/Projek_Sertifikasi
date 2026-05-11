<div class="p-6 text-center">
    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="text-red-500">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
    </div>
    <h3 class="text-lg font-bold text-gray-800 mb-2">Hapus Kategori?</h3>
    <p class="text-sm text-gray-500 mb-1">Kamu akan menghapus kategori:</p>
    <p class="text-base font-semibold text-gray-800 mb-6">{{ $kategori->nama_kategori }}</p>

    <div id="alert-hapus"></div>

    <div class="flex gap-3">
        <button onclick="tutupModal()"
            class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
            Batal
        </button>
        <button onclick="hapusKategori({{ $kategori->id_kategori }})"
            class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition">
            Ya, Hapus
        </button>
    </div>
</div>

<script>
function hapusKategori(id) {
    $.ajax({
        url: '/kategori/' + id + '/delete_ajax',
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: function(res) {
            if (res.status) {
                $('#alert-hapus').html(`
                    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                        ${res.message}
                    </div>`);
                setTimeout(() => reloadTable(), 1000);
            } else {
                $('#alert-hapus').html(`
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                        ${res.message}
                    </div>`);
            }
        }
    });
}
</script>