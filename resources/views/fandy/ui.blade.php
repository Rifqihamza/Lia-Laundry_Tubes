{{-- Font, dialog konfirmasi (bottom sheet) dan anti klik ganda --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: Inter, system-ui, sans-serif;
    }
</style>

<dialog id="konfirmasi" aria-labelledby="k-judul"
    class="mt-auto mb-0 mx-auto w-full max-w-lg rounded-t-3xl bg-white p-5 backdrop:bg-black/40">
    <div class="rounded-2xl bg-pink-50 p-4 mb-4">
        <h2 id="k-judul" class="text-2xl font-bold"></h2>
        <p id="k-detail" class="mt-2 font-semibold text-pink-700"></p>
        <p id="k-pesan" class="mt-2 text-gray-600"></p>
    </div>
    <button type="button" id="k-ya"
        class="w-full min-h-13.5 rounded-2xl bg-linear-to-r from-pink-600 to-pink-700 text-white font-semibold"></button>
    <button type="button" id="k-batal"
        class="mt-2 w-full min-h-13.5 rounded-2xl border border-pink-200 text-pink-700 font-semibold">Batal</button>
</dialog>

<script>
    (function() {
        const dialog = document.getElementById('konfirmasi');
        const isi = (id, teks) => document.getElementById(id).textContent = teks || '';
        let target = null;

        function kirim(form) {
            const tombol = form.querySelector('button[type="submit"]');
            tombol.disabled = true;
            tombol.textContent = 'Memproses...';
        }

        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.method !== 'post' || form.action.endsWith('/logout')) return;
            if (form.dataset.judul && typeof dialog.showModal === 'function') {
                e.preventDefault();
                target = form;
                isi('k-judul', form.dataset.judul);
                isi('k-detail', form.dataset.detail);
                isi('k-pesan', form.dataset.pesan);
                isi('k-ya', form.dataset.ya);
                dialog.showModal();
                return;
            }
            kirim(form);
        });

        document.getElementById('k-ya').addEventListener('click', function() {
            dialog.close();
            kirim(target);
            target.submit();
        });
        document.getElementById('k-batal').addEventListener('click', () => dialog.close());
        window.addEventListener('pageshow', e => {
            if (e.persisted) location.reload();
        });
    })();
</script>
