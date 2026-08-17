let pembimbinganIdForEdit = null;
let pembimbinganIdForValidate = null;

function confirmAction(options) {
    const defaults = {
        title: 'Konfirmasi',
        message: 'Apakah Anda yakin?',
        icon: 'question',
        confirmText: 'Ya',
        confirmColor: '#3085d6',
        cancelText: 'Batal',
        cancelColor: '#6c757d'
    };

    const settings = Object.assign({}, defaults, options);

    Swal.fire({
        title: settings.title,
        html: settings.message,
        icon: settings.icon,
        showCancelButton: true,
        confirmButtonColor: settings.confirmColor,
        cancelButtonColor: settings.cancelColor,
        confirmButtonText: settings.confirmText,
        cancelButtonText: settings.cancelText,
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed && settings.onConfirm) {
            settings.onConfirm();
        }
    });
}

function showNotification(message, type, reload = true) {
    const titles = {
        success: 'Berhasil!',
        error: 'Error!',
        warning: 'Peringatan',
        info: 'Informasi',
    };

    Swal.fire({
        title: titles[type] || 'Informasi',
        text: message,
        icon: type,
        confirmButtonText: 'OK'
    }).then(() => {
        if (reload) location.reload();
    });
}

function handleAjaxError(xhr, defaultMessage) {
    if (xhr.status === 422) {
        const errors = xhr.responseJSON?.errors;
        if (errors) {
            const errorMessages = Object.values(errors).map(e => e[0]).join('\n');
            Swal.fire('Error', errorMessages, 'error');
        } else {
            Swal.fire('Error', xhr.responseJSON?.message || defaultMessage || 'Terjadi kesalahan.', 'error');
        }
    } else {
        const error = xhr.responseJSON?.message || defaultMessage || 'Terjadi kesalahan.';
        Swal.fire('Error', error, 'error');
    }
}

function canModifyPembimbingan(role, status) {
    if (role !== 'Mahasiswa') {
        return true;
    }
    return status.toLowerCase() !== 'disetujui';
}

function getMagangMeta() {
    const meta = document.getElementById('pembimbingan-meta');
    return {
        mulaiMagang: meta ? (meta.dataset.mulaiMagang || '') : '',
        akhirMagang: meta ? (meta.dataset.akhirMagang || '') : '',
    };
}

function localTodayYmd() {
    const d = new Date();
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
}

/** Selaras PembimbinganRequest: min=mulai_magang, max=akhir_magang (atau hari ini jika akhir kosong). */
function setTanggalBounds() {
    const { mulaiMagang, akhirMagang } = getMagangMeta();
    const today = localTodayYmd();
    const maxTanggal = akhirMagang || today;

    if (mulaiMagang) {
        $('#tanggal').attr('min', mulaiMagang);
    } else {
        $('#tanggal').removeAttr('min');
    }
    $('#tanggal').attr('max', maxTanggal);
}

function tambahData() {
    pembimbinganIdForEdit = null;
    $('#myModalLabel').text('Tambah Pembimbingan');
    $('#myFormulir').attr('action', `${BASE_URL}/apps/pembimbingan/store`);
    $('#myFormulir').attr('method', 'POST');
    $('#myFormulir')[0].reset();
    $('#preview_dokumentasi').html('');

    // Reset tombol simpan jika sebelumnya dalam keadaan loading
    var $btn = $('#myModal').find('button[type="submit"]');
    $btn.prop('disabled', false).html('Simpan');

    setTanggalBounds();
    $('#myModal').modal('show');
}

function editData(id, urlShow, status = '', role = '') {
    if (!canModifyPembimbingan(role, status)) {
        showNotification('Pembimbingan yang sudah disetujui tidak dapat diedit.', 'warning', false);
        return;
    }

    pembimbinganIdForEdit = id;
    $('#myModalDetail').modal('hide');

    $.ajax({
        type: 'GET',
        url: urlShow,
        success: function(response) {
            $('#myModalLabel').text('Edit Pembimbingan');
            $('#myFormulir').attr('action', `${BASE_URL}/apps/pembimbingan/${id}/update`);
            $('#tanggal').val(response.tanggal);
            $('#catatan_mahasiswa').val(response.catatan_mahasiswa);

            setTanggalBounds();

            if (response.dokumentasi_url) {
                const fileName = response.dokumentasi ? response.dokumentasi.split('_').pop() : 'file';
                $('#preview_dokumentasi').html(
                    `<div class="alert alert-info"><strong>File saat ini:</strong> <a href="${response.dokumentasi_url}" target="_blank">${fileName}</a></div>`
                );
            } else {
                $('#preview_dokumentasi').html('');
            }

            $('#myModal').modal('show');
        },
        error: function(xhr) {
            handleAjaxError(xhr, 'Terjadi kesalahan saat mengambil data.');
        }
    });
}

function lihatData(id, urlShow) {
    // Reset teks saja — label Feedback Dosen tetap tampil (tidak di-hide).
    $('#detail_catatan_dosen').text('-');
    $('#input_catatan_dosen').val('');
    $('#input_catatan_dosen_container').hide();

    $.ajax({
        type: 'GET',
        url: urlShow,
        success: function(response) {
            const tanggal = new Date(response.tanggal).toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            const statusBadge = response.status_validasi === 'menunggu'
                ? '<span class="badge bg-warning">Menunggu</span>'
                : '<span class="badge bg-success">Disetujui</span>';

            const dokumentasiHtml = response.dokumentasi_url
                ? `<a href="${response.dokumentasi_url}" target="_blank" class="btn btn-sm btn-info"><i class="mdi mdi-file-document"></i> Lihat File</a>`
                : '<span class="text-muted">Tidak ada dokumentasi</span>';

            const currentStatus = response.status_validasi ? response.status_validasi.toLowerCase() : '';
            const isApproved = currentStatus === 'disetujui';
            const canModify = ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin'].includes(response.role)
                && (response.role !== 'Mahasiswa' || !isApproved);
            const canValidate = ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin'].includes(response.role);
            let actionButtons = '';

            if (canModify) {
                actionButtons += `
                    <button type="button" class="btn btn-warning me-2" onclick="editData('${response.id}', '${window.location.origin}/apps/pembimbingan/${response.id}/show', '${response.status_validasi}', '${response.role}')">Edit</button>
                    <button type="button" class="btn btn-danger me-2" onclick="hapusPembimbingan('${response.id}', '${window.location.origin}/apps/pembimbingan/${response.id}/destroy', '${response.status_validasi}', '${response.role}')">Hapus</button>
                `;
            }

            if (canValidate) {
                actionButtons += `
                    <button type="button" class="btn ${isApproved ? 'btn-danger' : 'btn-success'}"
                        id="btn_validate_pembimbingan"
                        data-id="${response.id}"
                        data-url="${window.location.origin}/apps/pembimbingan/${response.id}/validate"
                        data-status="${currentStatus}">
                        ${isApproved ? 'Batalkan Persetujuan' : 'Setujui'}
                    </button>
                `;
            }

            $('#detail_tanggal').html(tanggal);
            $('#detail_status').html(statusBadge);
            $('#detail_catatan_mahasiswa').text(response.catatan_mahasiswa || '-');
            $('#detail_dokumentasi').html(dokumentasiHtml);
            $('#detail_actions').html(actionButtons);

            renderFeedbackDosen(response.catatan_dosen, isApproved);

            // Textarea input catatan hanya saat dosen bisa setujui (status masih menunggu)
            if (canValidate && !isApproved) {
                $('#input_catatan_dosen').val('');
                $('#input_catatan_dosen_container').show();
            } else {
                $('#input_catatan_dosen_container').hide();
            }

            $('#myModalDetail').modal('show');
        },
        error: function(xhr) {
            handleAjaxError(xhr, 'Terjadi kesalahan saat mengambil data.');
        }
    });
}

/**
 * Label Feedback Dosen selalu tampil (sama seperti Catatan Mahasiswa).
 * Hanya isi teks yang diganti — container tidak pernah di-hide.
 */
function renderFeedbackDosen(catatanDosen, isApproved) {
    const catatan = (catatanDosen == null ? '' : String(catatanDosen)).trim();

    if (catatan !== '') {
        $('#detail_catatan_dosen').text(catatan);
        return;
    }

    if (isApproved) {
        $('#detail_catatan_dosen').text('Belum ada feedback dari dosen.');
        return;
    }

    $('#detail_catatan_dosen').text('-');
}

function hapusPembimbingan(id, url, status = '', role = '') {
    if (!canModifyPembimbingan(role, status)) {
        showNotification('Pembimbingan yang sudah disetujui tidak dapat dihapus.', 'warning', false);
        return;
    }

    confirmAction({
        title: 'Hapus Pembimbingan?',
        message: 'Pembimbingan ini akan dihapus secara <strong>permanen</strong> dan tidak dapat dikembalikan.',
        icon: 'warning',
        confirmText: 'Ya, Hapus!',
        confirmColor: '#d33',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Pembimbingan berhasil dihapus.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat menghapus pembimbingan.');
                }
            });
        }
    });
}

function approveAllPembimbingan(mahasiswaId, mahasiswaName, formAction) {
    ActivityJournal.approveAll('pembimbingan', mahasiswaName, formAction);
}

function publishPembimbingan(mahasiswaId, mahasiswaName, formAction) {
    ActivityJournal.publish(
        'pembimbingan',
        mahasiswaName,
        formAction,
        'Setelah dipublikasikan, mahasiswa dapat mencetak kartu kendali bimbingan.'
    );
}

function unpublishPembimbingan(mahasiswaId, mahasiswaName, formAction) {
    ActivityJournal.unpublish(
        'pembimbingan',
        mahasiswaName,
        formAction,
        'Mahasiswa tidak akan bisa mencetak kartu kendali setelah publikasi dibatalkan.'
    );
}

function validatePembimbingan(pembimbinganId, formAction, currentStatus, catatanDosenPrefill) {
    const isApproved = currentStatus === 'disetujui';
    // Ambil catatan SEBELUM Swal dibuka (hindari hilang saat fokus pindah ke SweetAlert)
    const catatanDariModal = (typeof catatanDosenPrefill === 'string')
        ? catatanDosenPrefill
        : ($('#input_catatan_dosen').val() || '');

    confirmAction({
        title: isApproved ? 'Batalkan Persetujuan?' : 'Setujui Pembimbingan?',
        message: isApproved
            ? `Apakah Anda yakin ingin <strong>membatalkan persetujuan</strong> pembimbingan ini?<br><br><small class="text-muted">Mahasiswa akan bisa mengedit/menghapus pembimbingan ini kembali.</small>`
            : `Apakah Anda yakin ingin <strong>menyetujui</strong> pembimbingan ini?<br><br><small class="text-muted">Mahasiswa tidak akan bisa mengubah pembimbingan yang sudah disetujui.</small>`,
        icon: 'question',
        confirmText: isApproved ? 'Ya, Batalkan!' : 'Ya, Setujui!',
        confirmColor: isApproved ? '#ffc107' : '#28a745',
        onConfirm: function() {
            const data = {
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            let catatanDosen = '';
            if (!isApproved) {
                catatanDosen = (catatanDariModal || $('#input_catatan_dosen').val() || '').trim();
                if (catatanDosen) {
                    data.catatan_dosen = catatanDosen;
                }
            }

            $.ajax({
                type: 'POST',
                url: formAction,
                data: data,
                success: function(response) {
                    // Update UI dulu agar feedback tidak "hilang sekejap" sebelum reload.
                    const status = (response.status_validasi || (isApproved ? 'menunggu' : 'disetujui')).toLowerCase();
                    const catatan = response.catatan_dosen != null ? response.catatan_dosen : catatanDosen;
                    renderFeedbackDosen(catatan, status === 'disetujui');
                    $('#input_catatan_dosen_container').hide();
                    $('#detail_status').html(
                        status === 'menunggu'
                            ? '<span class="badge bg-warning">Menunggu</span>'
                            : '<span class="badge bg-success">Disetujui</span>'
                    );

                    showNotification(response.message || 'Pembimbingan berhasil divalidasi.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat memvalidasi pembimbingan.');
                }
            });
        }
    });
}

$(document).ready(function() {

    // ─── Cascading filter modal export excel pembimbingan ───────────────────
    var pembimbinganFilterMeta = document.getElementById('pembimbingan-filter-meta');
    if (pembimbinganFilterMeta) {
        var urlFilterDosen    = pembimbinganFilterMeta.dataset.urlDosen;
        var urlFilterKelompok = pembimbinganFilterMeta.dataset.urlKelompok;

        // Helper: rebuild options pada sebuah <select>
        function rebuildOptions($select, data, emptyLabel) {
            var currentVal = $select.val();
            $select.empty().append('<option value="">' + emptyLabel + '</option>');
            $.each(data, function(i, item) {
                $select.append($('<option>', { value: item.id, text: item.nama_dosen || item.nama_kelompok }));
            });
            if ($select.find('option[value="' + currentVal + '"]').length) {
                $select.val(currentVal);
            }
        }

        function setHint($el, text) {
            $el.text(text ? '(' + text + ')' : '');
        }

        // Prodi berubah → reload dosen → reset kelompok
        $('#exp_prodi').on('change', function() {
            var idProdi = $(this).val();

            $('#exp_kelompok').empty().append('<option value="">-- Semua Kelompok --</option>');
            setHint($('#label_exp_kelompok_hint'), '');

            $.ajax({
                url: urlFilterDosen,
                data: { id_program_studi: idProdi },
                success: function(data) {
                    rebuildOptions($('#exp_dosen'), data, '-- Semua Dosen --');
                    setHint($('#label_exp_dosen_hint'), idProdi ? 'dari prodi dipilih' : '');
                }
            });
        });

        // Dosen berubah → reload kelompok berdasarkan prodi + dosen
        $('#exp_dosen').on('change', function() {
            var idDosen = $(this).val();
            var idProdi = $('#exp_prodi').val();

            var hintParts = [];
            if (idProdi) hintParts.push('prodi dipilih');
            if (idDosen) hintParts.push('dosen dipilih');
            setHint($('#label_exp_kelompok_hint'), hintParts.length ? 'dari ' + hintParts.join(' & ') : '');

            $.ajax({
                url: urlFilterKelompok,
                data: { id_program_studi: idProdi, id_dosen: idDosen },
                success: function(data) {
                    rebuildOptions($('#exp_kelompok'), data, '-- Semua Kelompok --');
                }
            });
        });

        // Reset saat modal dibuka ulang
        $('#modalExportExcelPembimbingan').on('show.bs.modal', function() {
            $('#exp_prodi, #exp_dosen, #exp_kelompok').val('');
            setHint($('#label_exp_dosen_hint'), '');
            setHint($('#label_exp_kelompok_hint'), '');
        });
    }
    // ────────────────────────────────────────────────────────────────────────

    // Handler tombol Setujui / Batalkan Persetujuan di modal detail
    $('#myModalDetail').on('click', '#btn_validate_pembimbingan', function() {
        const id = $(this).data('id');
        const url = $(this).data('url');
        const status = $(this).data('status');
        // Tangkap feedback dari modal SEBELUM konfirmasi Swal
        const catatan = ($('#input_catatan_dosen').val() || '').trim();
        validatePembimbingan(id, url, status, catatan);
    });

    // Bersihkan isi detail saat modal ditutup (label Feedback tetap ada, hanya teks di-reset)
    $('#myModalDetail').on('hidden.bs.modal', function() {
        $('#detail_tanggal').text('-');
        $('#detail_status').html('-');
        $('#detail_catatan_mahasiswa').text('-');
        $('#detail_catatan_dosen').text('-');
        $('#detail_dokumentasi').html('-');
        $('#detail_actions').empty();
        $('#input_catatan_dosen').val('');
        $('#input_catatan_dosen_container').hide();
    });

    // Saat dosen mengetik feedback, mirror ke label Feedback Dosen agar tidak "hilang sekejap"
    $('#myModalDetail').on('input', '#input_catatan_dosen', function() {
        const val = ($(this).val() || '').trim();
        $('#detail_catatan_dosen').text(val !== '' ? val : '-');
    });

    // Reset tombol simpan saat modal ditutup
    $('#myModal').on('hidden.bs.modal', function() {
        $(this).find('button[type="submit"]').prop('disabled', false).html('Simpan');
    });

    $('#dokumentasi').on('change', function() {
        const file = this.files[0];
        if (!file) return;

        const maxSize = 2 * 1024 * 1024;
        const allowedFormats = ['image/jpeg', 'image/png', 'application/pdf'];

        if (file.size > maxSize) {
            Swal.fire('Error', 'Ukuran file tidak boleh lebih dari 2MB.', 'error');
            $(this).val('');
            return;
        }

        if (!allowedFormats.includes(file.type)) {
            Swal.fire('Error', 'Format file harus jpg, png, atau pdf.', 'error');
            $(this).val('');
            return;
        }

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_dokumentasi').html(
                    `<img src="${e.target.result}" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">`
                );
            };
            reader.readAsDataURL(file);
        } else {
            $('#preview_dokumentasi').html(`<p class="text-muted">File PDF dipilih: ${file.name}</p>`);
        }
    });

    $('#myFormulir').on('submit', function(e) {
        e.preventDefault();

        const $btn = $('#btnSimpanPembimbingan');
        const formData = new FormData(this);
        const action = $(this).attr('action');

        $.ajax({
            type: 'POST',
            url: action,
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function(response) {
                $('#myModal').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message || 'Pembimbingan berhasil disimpan.',
                    confirmButtonText: 'Oke',
                }).then(function() {
                    location.reload();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('Simpan');

                let pesan = 'Terjadi kesalahan.';
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        pesan = Object.values(errors).map(function(e) { return e[0]; }).join('\n');
                    } else {
                        pesan = xhr.responseJSON?.message || 'Terjadi kesalahan validasi.';
                    }
                } else {
                    pesan = xhr.responseJSON?.message || 'Terjadi kesalahan.';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: pesan,
                });
            }
        });
    });

});

$(document).ready(function () {
    $('#formExportPembimbingan').on('submit', function () {
        var $btn = $('#btnDownloadPembimbingan');
        setTimeout(function () {
            $btn.prop('disabled', false).html('<i class="mdi mdi-download me-1"></i> Download Excel');
        }, 3000);
    });
});
