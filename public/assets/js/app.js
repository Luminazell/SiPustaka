
// ==============================
// SIPUSTAKA - APPLICATION JS
// ==============================

document.addEventListener('DOMContentLoaded', function () {

    // Menampilkan tanggal saat ini
    const dateElements = document.querySelectorAll('.current-date');

    dateElements.forEach(function (element) {
        const now = new Date();

        element.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    });

    // Konfirmasi sebelum menghapus data
    const deleteButtons = document.querySelectorAll('[data-confirm]');

    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            const message = button.dataset.confirm || 'Apakah Anda yakin ingin menghapus data ini?';

            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Menutup notifikasi secara otomatis
    const alerts = document.querySelectorAll('.alert-auto-close');

    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.4s ease';
            alert.style.opacity = '0';

            setTimeout(function () {
                alert.remove();
            }, 400);
        }, 4000);
    });

});
