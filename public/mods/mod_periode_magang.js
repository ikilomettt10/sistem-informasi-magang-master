function getPeriodeMeta() {
    const el = document.getElementById('periode-magang-meta');
    return {
        role: el?.dataset?.role || '',
        canEditSemesterTahun: el?.dataset?.canEditSemesterTahun === '1',
    };
}

function tambahData() {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/periode-magang/store`);
    $('#myModalLabel').html('Tambah Periode Magang');
    $('#myFormulir')[0].reset();
    $('#semesterTahunFields').show();
    $('#semester').prop('disabled', false).prop('required', true);
    $('#tahun_akademik').prop('disabled', false).prop('required', true);
    $('#myModal').modal('show');
}

function editData(id, urlShow) {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/periode-magang/${id}/update`);
    $('#myModalLabel').html('Ubah Periode Magang');

    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#semester').val(response.semester);
            $('#tahun_akademik').val(response.tahun_akademik);
            $('#mulai_daftar').val(response.mulai_daftar);
            $('#akhir_daftar').val(response.akhir_daftar);
            $('#mulai_magang').val(response.mulai_magang);
            $('#akhir_magang').val(response.akhir_magang);
            $('#mulai_pemberkasan').val(response.mulai_pemberkasan);
            $('#akhir_pemberkasan').val(response.akhir_pemberkasan);

            // Koordinator Magang hanya edit jadwal; Super Admin boleh edit semester/tahun.
            const meta = getPeriodeMeta();
            if (!meta.canEditSemesterTahun) {
                $('#semesterTahunFields').hide();
                $('#semester').prop('disabled', true).prop('required', false);
                $('#tahun_akademik').prop('disabled', true).prop('required', false);
            } else {
                $('#semesterTahunFields').show();
                $('#semester').prop('disabled', false).prop('required', true);
                $('#tahun_akademik').prop('disabled', false).prop('required', true);
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
        },
    });

    $('#myModal').modal('show');
}

function buildPeriodeDeleteBlockedHtml(label, kelompok, magang, kuota) {
    const lines = [];
    if (kelompok > 0) lines.push(`• <strong>${kelompok}</strong> kelompok pendaftaran`);
    if (magang > 0) lines.push(`• <strong>${magang}</strong> data Magang mahasiswa`);
    if (kuota > 0) lines.push(`• <strong>${kuota}</strong> kuota dosen`);

    return `
        Periode <strong>${label || '-'}</strong> tidak dapat dihapus karena sudah digunakan:<br><br>
        ${lines.join('<br>')}<br><br>
        Hapus dapat menghilangkan data magang. Biarkan sebagai arsip, atau nonaktifkan saja.
    `;
}

function formatAjaxErrorMessage(message) {
    if (!message) return 'Terjadi kesalahan';
    return String(message).replace(/\n/g, '<br>');
}

function hapusPeriode(el) {
    const url = el.dataset.url;
    const label = el.dataset.label || '-';
    const isActive = el.dataset.active === '1';
    const kelompok = parseInt(el.dataset.kelompok || '0', 10);
    const magang = parseInt(el.dataset.magang || '0', 10);
    const kuota = parseInt(el.dataset.kuota || '0', 10);
    const usedTotal = kelompok + magang + kuota;

    if (isActive) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak dapat dihapus',
            html: 'Periode Magang aktif tidak dapat dihapus.<br>Nonaktifkan terlebih dahulu, atau aktifkan periode lain.',
        });
        return;
    }

    if (usedTotal > 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak dapat dihapus',
            html: buildPeriodeDeleteBlockedHtml(label, kelompok, magang, kuota),
        });
        return;
    }

    Swal.fire({
        title: 'Hapus Periode?',
        html: `Hapus periode <strong>${label}</strong>?<br><small class="text-muted">Periode ini belum dipakai pendaftaran dan dapat dihapus.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak dapat dihapus',
                        html: formatAjaxErrorMessage(xhr.responseJSON?.message || 'Terjadi kesalahan'),
                    });
                },
            });
        }
    });
}

function changeIsActive(url, currentStatus) {
    const active = currentStatus == 0 ? 1 : 0;

    Swal.fire({
        title: 'Konfirmasi',
        html: active === 1
            ? 'Aktifkan periode ini?<br><br><small class="text-muted">Kuota perusahaan untuk jurusan ini akan direset. Data kelompok/magang periode lama tetap di periodenya (tidak dipindah).</small>'
            : 'Nonaktifkan periode ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya',
        cancelButtonText: 'Tidak',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `${url}?is=${active}`,
                type: 'GET',
                success: function (data) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: xhr.responseJSON?.message || 'Terjadi kesalahan',
                    }).then(() => {
                        window.location.reload();
                    });
                },
            });
        } else {
            window.location.reload();
        }
    });
}
