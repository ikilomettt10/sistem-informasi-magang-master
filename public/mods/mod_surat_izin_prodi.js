function terbitkanSuratIzinProdi() {
    const form = document.getElementById('formTerbitkanSuratIzinProdi');

    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        const nomor = (document.getElementById('nomor_surat')?.value || '').trim();
        const tanggal = document.getElementById('tanggal_surat')?.value || '';

        if (!nomor || !tanggal) {
            event.preventDefault();

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap',
                    text: 'Nomor dan tanggal surat wajib diisi.',
                });
            }

            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Menerbitkan...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () {
                    Swal.showLoading();
                },
            });
        }
    });
}

function editNomorSuratIzinProdi() {
    const form = document.getElementById('formEditNomorSuratIzinProdi');

    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        const nomor = (document.getElementById('edit_nomor_surat')?.value || '').trim();

        if (!nomor) {
            event.preventDefault();

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap',
                    text: 'Nomor surat wajib diisi.',
                });
            }

            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () {
                    Swal.showLoading();
                },
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    terbitkanSuratIzinProdi();
    editNomorSuratIzinProdi();

    const downloadUrl = document.querySelector('[data-surat-download-url]')?.getAttribute('data-surat-download-url');
    if (downloadUrl) {
        window.open(downloadUrl, '_blank');
    }
});
