document.addEventListener('DOMContentLoaded', function () {
    const btnProses = document.getElementById('btn-proses-vikor');
    const overlay = document.getElementById('vikor-loading-overlay');
    const iconLoading = document.getElementById('icon-proses-loading');
    const textProses = document.getElementById('text-proses-vikor');

    if (btnProses && overlay) {
        btnProses.addEventListener('click', function (e) {
            e.preventDefault();
            const targetUrl = this.getAttribute('href');

            // Ubah tombol ke status loading & cegah klik ganda
            this.classList.add('pointer-events-none', 'opacity-80');
            if (iconLoading) iconLoading.classList.remove('hidden');
            if (textProses) textProses.textContent = 'Memproses...';

            // Tampilkan overlay loading
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');

            // Jeda 700ms agar animasi loading terlihat sebelum langkah muncul
            setTimeout(function () {
                window.location.href = targetUrl;
            }, 700);
        });
    }

    // Reset tampilan jika user menekan tombol Back di browser
    window.addEventListener('pageshow', function () {
        if (overlay) {
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
        }
        if (btnProses) {
            btnProses.classList.remove('pointer-events-none', 'opacity-80');
        }
        if (iconLoading) iconLoading.classList.add('hidden');
        if (textProses) textProses.textContent = 'Proses VIKOR';
    });
});
