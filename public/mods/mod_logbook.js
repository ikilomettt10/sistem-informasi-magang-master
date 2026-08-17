let logbookIdForEdit = null;
let logbookIdForValidate = null;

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
        const errors = xhr.responseJSON.errors;
        const errorMessages = Object.keys(errors).map(key => errors[key][0]).join('\n');
        Swal.fire('Error', errorMessages, 'error');
    } else {
        const error = xhr.responseJSON?.message || defaultMessage || 'Terjadi kesalahan.';
        Swal.fire('Error', error, 'error');
    }
}

function canModifyLogbook(role, status) {
    if (role !== 'Mahasiswa') {
        return true;
    }
    return status.toLowerCase() !== 'disetujui';
}

function tambahData() {
    logbookIdForEdit = null;
    $('#myModalLabel').text('Tambah Logbook');
    $('#myFormulir').attr('action', `${BASE_URL}/apps/logbook/store`);
    $('#myFormulir').attr('method', 'POST');
    $('#myFormulir')[0].reset();
    $('#preview_dokumentasi').html('');

    // Reset tombol simpan jika sebelumnya dalam keadaan loading
    var $btn = $('#myModal').find('button[type="submit"]');
    $btn.prop('disabled', false).html('Simpan');

    applyTanggalBounds();
    $('#myModal').modal('show');
}

/** Tanggal lokal YYYY-MM-DD (hindari toISOString/UTC yang bisa mundur 1 hari di WIB). */
function localTodayYmd() {
    var d = new Date();
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
}

/**
 * Batas tanggal selaras LogbookRequest:
 * - min = mulai_magang (jika ada)
 * - max = akhir_magang (jika ada), else hari ini
 * Jangan pakai max=today bila akhir_magang ada — itu membuat min>max
 * saat periode belum dimulai (contoh dummy: mulai 2026-08-01, hari ini 2026-07-29).
 */
function applyTanggalBounds() {
    var meta = document.getElementById('logbook-calendar-meta');
    var mulaiMagang = meta ? (meta.dataset.mulaiMagang || '') : '';
    var akhirMagang = meta ? (meta.dataset.akhirMagang || '') : '';
    var today = localTodayYmd();
    var maxTanggal = akhirMagang || today;

    if (mulaiMagang) {
        $('#tanggal').attr('min', mulaiMagang);
    } else {
        $('#tanggal').removeAttr('min');
    }
    $('#tanggal').attr('max', maxTanggal);
}

function editData(id, urlShow, status = '', role = '') {
    if (!canModifyLogbook(role, status)) {
        showNotification('Logbook yang sudah disetujui tidak dapat diedit.', 'warning', false);
        return;
    }

    logbookIdForEdit = id;
    $('#myModalDetail').modal('hide');

    $.ajax({
        type: 'GET',
        url: urlShow,
        success: function(response) {
            $('#myModalLabel').text('Edit Logbook');
            $('#myFormulir').attr('action', `${BASE_URL}/apps/logbook/${id}/update`);
            $('#tanggal').val(response.tanggal);
            $('#kegiatan').val(response.kegiatan);

            applyTanggalBounds();

            if (response.dokumentasi_url) {
                const fileName = response.dokumentasi_kegiatan ? response.dokumentasi_kegiatan.split('_').pop() : 'file';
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
            const canModify = ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin'].includes(response.role) && (response.role !== 'Mahasiswa' || !isApproved);
            const canValidate = ['Pembimbing_Lapang', 'Koordinator_Magang', 'Super_Admin'].includes(response.role);
            let actionButtons = '';

            if (canModify) {
                actionButtons += `
                    <button type="button" class="btn btn-warning me-2" onclick="editData('${response.id}', '${window.location.origin}/apps/logbook/${response.id}/show', '${response.status_validasi}', '${response.role}')">Edit</button>
                    <button type="button" class="btn btn-danger me-2" onclick="hapusLogbook('${response.id}', '${window.location.origin}/apps/logbook/${response.id}/destroy', '${response.status_validasi}', '${response.role}')">Hapus</button>
                `;
            }

            if (canValidate) {
                actionButtons += `
                    <button type="button" class="btn ${isApproved ? 'btn-danger' : 'btn-success'}" onclick="validateLogbook('${response.id}', '${window.location.origin}/apps/logbook/${response.id}/validate', '${currentStatus}')">
                        ${isApproved ? 'Batalkan Persetujuan' : 'Setujui'}
                    </button>
                `;
            }

            $('#detail_tanggal').html(tanggal);
            $('#detail_status').html(statusBadge);
            $('#detail_kegiatan').text(response.kegiatan);
            $('#detail_dokumentasi').html(dokumentasiHtml);
            $('#detail_actions').html(actionButtons);

            $('#myModalDetail').modal('show');
        },
        error: function(xhr) {
            handleAjaxError(xhr, 'Terjadi kesalahan saat mengambil data.');
        }
    });
}

function hapusLogbook(id, url, status = '', role = '') {
    if (!canModifyLogbook(role, status)) {
        showNotification('Logbook yang sudah disetujui tidak dapat dihapus.', 'warning', false);
        return;
    }

    confirmAction({
        title: 'Hapus Logbook?',
        message: 'Logbook ini akan dihapus secara <strong>permanen</strong> dan tidak dapat dikembalikan.',
        icon: 'warning',
        confirmText: 'Ya, Hapus!',
        confirmColor: '#d33',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Logbook berhasil dihapus.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat menghapus logbook.');
                }
            });
        }
    });
}

function validasiLogbook(id) {
    logbookIdForValidate = id;
    $('#validasi_logbook_id').val(id);
    $('#myFormulirValidasi').attr('action', `/apps/logbook/${id}/validate`);
    $('#myModalValidasi').modal('show');
}

function approveAllLogbook(mahasiswaId, mahasiswaName, formAction) {
    ActivityJournal.approveAll('logbook', mahasiswaName, formAction);
}

function publishLogbook(mahasiswaId, mahasiswaName, formAction) {
    ActivityJournal.publish(
        'logbook',
        mahasiswaName,
        formAction,
        'Setelah dipublikasikan, mahasiswa dapat mencetak logbooknya.'
    );
}

function unpublishLogbook(mahasiswaId, mahasiswaName, formAction) {
    ActivityJournal.unpublish(
        'logbook',
        mahasiswaName,
        formAction,
        'Mahasiswa tidak akan bisa mencetak logbook setelah publikasi dibatalkan.'
    );
}

function validateLogbook(logbookId, formAction, currentStatus) {
    const isApproved = currentStatus === 'disetujui';

    confirmAction({
        title: isApproved ? 'Batalkan Persetujuan?' : 'Setujui Logbook?',
        message: isApproved
            ? `Apakah Anda yakin ingin <strong>membatalkan persetujuan</strong> logbook ini?<br><br><small class="text-muted">Mahasiswa akan bisa mengedit/menghapus logbook ini kembali.</small>`
            : `Apakah Anda yakin ingin <strong>menyetujui</strong> logbook ini?<br><br><small class="text-muted">Mahasiswa tidak akan bisa mengubah logbook yang sudah disetujui.</small>`,
        icon: 'question',
        confirmText: isApproved ? 'Ya, Batalkan!' : 'Ya, Setujui!',
        confirmColor: isApproved ? '#ffc107' : '#28a745',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: formAction,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Logbook berhasil divalidasi.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat memvalidasi logbook.');
                }
            });
        }
    });
}

$(document).ready(function() {

    // ─── Cascading filter modal export excel ────────────────────────────────
    var filterMeta = document.getElementById('logbook-filter-meta');
    if (filterMeta) {
        var urlFilterDosen    = filterMeta.dataset.urlDosen;
        var urlFilterKelompok = filterMeta.dataset.urlKelompok;

        // Helper: rebuild options pada sebuah <select>
        function rebuildOptions($select, data, emptyLabel) {
            var currentVal = $select.val();
            $select.empty().append('<option value="">' + emptyLabel + '</option>');
            $.each(data, function(i, item) {
                $select.append($('<option>', { value: item.id, text: item.nama_dosen || item.nama_kelompok }));
            });
            // Pertahankan pilihan sebelumnya jika masih ada
            if ($select.find('option[value="' + currentVal + '"]').length) {
                $select.val(currentVal);
            }
        }

        // Helper: update hint label
        function setHint($el, text) {
            $el.text(text ? '(' + text + ')' : '');
        }

        // Saat prodi berubah → reload dosen → reset kelompok
        $('#filter_prodi').on('change', function() {
            var idProdi = $(this).val();
            var prodiText = $(this).find('option:selected').text();

            // Reset kelompok dulu
            $('#filter_kelompok').empty().append('<option value="">-- Semua Kelompok --</option>');
            setHint($('#label_kelompok_hint'), '');

            // Reload dosen
            $.ajax({
                url: urlFilterDosen,
                data: { id_program_studi: idProdi },
                success: function(data) {
                    rebuildOptions($('#filter_dosen'), data, '-- Semua Dosen --');
                    var hint = idProdi ? 'dari prodi dipilih' : '';
                    setHint($('#label_dosen_hint'), hint);
                }
            });
        });

        // Saat dosen berubah → reload kelompok berdasarkan prodi + dosen
        $('#filter_dosen').on('change', function() {
            var idDosen = $(this).val();
            var idProdi = $('#filter_prodi').val();
            var dosenText = $(this).find('option:selected').text();

            var hintParts = [];
            if (idProdi) hintParts.push('prodi dipilih');
            if (idDosen) hintParts.push('dosen dipilih');
            setHint($('#label_kelompok_hint'), hintParts.length ? 'dari ' + hintParts.join(' & ') : '');

            $.ajax({
                url: urlFilterKelompok,
                data: { id_program_studi: idProdi, id_dosen: idDosen },
                success: function(data) {
                    rebuildOptions($('#filter_kelompok'), data, '-- Semua Kelompok --');
                }
            });
        });

        // Reset semua filter saat modal dibuka ulang
        $('#modalExportExcel').on('show.bs.modal', function() {
            $('#filter_prodi, #filter_dosen, #filter_kelompok').val('');
            setHint($('#label_dosen_hint'), '');
            setHint($('#label_kelompok_hint'), '');
        });
    }
    // ────────────────────────────────────────────────────────────────────────

    // Reset tombol simpan saat modal ditutup
    $('#myModal').on('hidden.bs.modal', function() {
        $(this).find('button[type="submit"]').prop('disabled', false).html('Simpan');
    });

    // Cegah global app.js handler intercept tombol simpan di modal logbook
    $('#myModal').on('click', 'button[type="submit"]', function(e) {
        e.stopPropagation();
    });

    $('#dokumentasi_kegiatan').on('change', function() {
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

        const formData = new FormData(this);
        const action = $(this).attr('action');

        // Disable tombol simpan dan tampilkan spinner
        var $submitBtn = $('#myModal').find('button[type="submit"]');
        $submitBtn.prop('disabled', true).html('<i class="bx bx-loader bx-spin me-1"></i> Menyimpan...');

        // Tampilkan SweetAlert loading seperti pola plotting dosen
        Swal.fire({
            title: 'Menyimpan...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function() {
                Swal.showLoading();
            },
        });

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
                    text: response.message || 'Logbook berhasil disimpan.',
                    confirmButtonText: 'Oke',
                }).then(function() {
                    location.reload();
                });
            },
            error: function(xhr) {
                // Restore tombol simpan sebelum tampil pesan error
                $submitBtn.prop('disabled', false).html('Simpan');
                Swal.close();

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

    $('#myFormulirValidasi').on('submit', function(e) {
        e.preventDefault();

        const action = $(this).attr('action');

        $.ajax({
            type: 'POST',
            url: action,
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status_validasi: 'disetujui'
            },
            success: function(response) {
                $('#myModalValidasi').modal('hide');
                showNotification(response.message || 'Logbook berhasil divalidasi.', 'success', true);
            },
            error: function(xhr) {
                handleAjaxError(xhr, 'Terjadi kesalahan saat memvalidasi logbook.');
            }
        });
    });

    $('#formExportLogbook').on('submit', function () {
        var $btn = $('#btnDownloadLogbook');
        setTimeout(function () {
            $btn.prop('disabled', false).html('<i class="mdi mdi-download me-1"></i> Download Excel');
        }, 3000);
    });

});
