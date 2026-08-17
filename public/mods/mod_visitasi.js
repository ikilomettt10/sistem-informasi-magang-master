/**
 * Visitasi module – tugaskan, publish antrian, edit/hapus/publish assignment,
 * gallery delete/preview, export modal, tab switch.
 * Data from blade meta/json: #all-dosens-json, #visitasi-tugaskan-meta,
 * #visitasi-publish-meta, #visitasi-edit-meta, #visitasi-gallery-meta
 */

function getAllDosensData() {
    var el = document.getElementById('all-dosens-json');
    if (!el) return [];
    try {
        return JSON.parse(el.textContent);
    } catch (e) {
        return [];
    }
}

function getTugaskanMeta() {
    var el = document.getElementById('visitasi-tugaskan-meta');
    return {
        kelompokUrl: el ? el.dataset.kelompokUrl : '',
    };
}

function getPublishMeta() {
    var el = document.getElementById('visitasi-publish-meta');
    return {
        publishUrl: el ? el.dataset.publishUrl : '',
        publishSemuaUrl: el ? el.dataset.publishSemuaUrl : '',
    };
}

function getEditMeta() {
    var el = document.getElementById('visitasi-edit-meta');
    var base = el ? el.dataset.showUrl : '';
    return {
        showUrl: base + '/__ID__/show',
        updateUrl: base + '/__ID__/update',
        deleteUrl: base + '/__ID__/destroy',
        baseUrl: base,
    };
}

function getGalleryMeta() {
    var el = document.getElementById('visitasi-gallery-meta');
    return {
        baseUrl: el ? el.dataset.baseUrl : '',
    };
}

// ─── Tugaskan Visitasi ───────────────────────────────────────────────────────

function tugaskanVisitasi() {
    $('#kelompokContainer, #kelompokEmpty, #kelompokLoading, #tanggalSection').addClass('d-none');
    $('#btnSimpanTugaskan').prop('disabled', true);
    $('#kelompokList').empty();
    $('#id_perusahaan').val(null).trigger('change.select2');
    $('#modalTugaskan').modal('show');
}
window.tugaskanVisitasi = tugaskanVisitasi;

function buildDosenOptions(selectedId) {
    var opts = '<option value="">-- Pilih Visitor --</option>';
    getAllDosensData().forEach(function (d) {
        var sel = d.id == selectedId ? 'selected' : '';
        opts += '<option value="' + d.id + '" ' + sel + '>' + d.nama + '</option>';
    });
    return opts;
}

// ─── Publish antrian ─────────────────────────────────────────────────────────

function publishSatu(visitasiId) {
    var meta = getPublishMeta();
    confirmAction({
        title: 'Publish Penugasan?',
        text: 'Dosen akan dapat melihat penugasan ini setelah dipublish.',
        icon: 'question',
        confirmButtonColor: '#3b5de7',
        cancelButtonColor: '#adb5bd',
        confirmText: 'Ya, Publish',
    }).then(function (ok) {
        if (!ok) return;

        postForm(meta.publishUrl + '/' + visitasiId + '/publish', {}, {
            success: function (res) {
                $('#row-antrian-' + visitasiId).fadeOut(300, function () {
                    $(this).remove();
                    updateAntrianBadge();
                });
                toastSuccess(res.message).then(function () {
                    location.reload();
                });
            },
            error: function (xhr) {
                toastError((xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan.');
            },
        });
    });
}
window.publishSatu = publishSatu;

function publishSemua() {
    var meta = getPublishMeta();
    confirmAction({
        title: 'Publish Semua Penugasan?',
        text: 'Semua dosen dalam antrian ini akan mendapat akses ke penugasan mereka.',
        icon: 'question',
        confirmButtonColor: '#3b5de7',
        cancelButtonColor: '#adb5bd',
        confirmText: 'Ya, Publish Semua',
    }).then(function (ok) {
        if (!ok) return;

        postForm(meta.publishSemuaUrl, {}, {
            success: function (res) {
                toastSuccess(res.message).then(function () {
                    location.reload();
                });
            },
            error: function (xhr) {
                toastError((xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan.');
            },
        });
    });
}
window.publishSemua = publishSemua;

function updateAntrianBadge() {
    var remaining = $('#tbody-antrian tr:visible').length;
    var badgeEl = document.querySelector('[href="#tab-antrian"] .badge');

    if (remaining === 0) {
        if (badgeEl) badgeEl.remove();
        $('#tbody-antrian').closest('.table-responsive').replaceWith(
            '<div class="text-center py-5 text-muted">' +
                '<i class="bx bx-check-circle fs-1 text-success d-block mb-2"></i>' +
                '<p class="mb-0">Semua penugasan sudah dipublish.</p>' +
            '</div>'
        );
    } else if (badgeEl) {
        badgeEl.textContent = remaining;
    }
}

// ─── Switch tab ──────────────────────────────────────────────────────────────

function switchToAntrian() {
    var tabEl = document.querySelector('[href="#tab-antrian"]');
    if (tabEl) {
        bootstrap.Tab.getOrCreateInstance(tabEl).show();
    }
}
window.switchToAntrian = switchToAntrian;

// ─── Edit / hapus / publish / unpublish assignment ───────────────────────────

function editVisitasi(visitasiId) {
    var meta = getEditMeta();
    var url = meta.showUrl.replace('__ID__', visitasiId);
    $.get(url, function (data) {
        var tglPenugasan = data.tanggal_penugasan
            ? data.tanggal_penugasan.toString().substring(0, 10)
            : '';
        var tglVisitasi = data.tanggal_visitasi
            ? data.tanggal_visitasi.toString().substring(0, 10)
            : '';

        $('#edit_tanggal_penugasan').val(tglPenugasan);
        $('#edit_tanggal_visitasi').val(tglVisitasi);
        $('#edit_status_visitasi').val(data.status_visitasi);
        $('#edit_catatan').val(data.catatan);

        $('#formEdit').attr('action', meta.updateUrl.replace('__ID__', visitasiId));
        $('#modalEdit').modal('show');
    }).fail(function () {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal memuat data visitasi.',
        });
    });
}
window.editVisitasi = editVisitasi;

function hapusAssignment(visitasiId) {
    var meta = getEditMeta();
    Swal.fire({
        title: 'Hapus Assignment?',
        text: 'Assignment visitasi akan dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3b5de7',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
    }).then(function (result) {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: meta.deleteUrl.replace('__ID__', visitasiId),
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function () {
                    window.location.reload();
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan saat menghapus.',
                    });
                },
            });
        }
    });
}
window.hapusAssignment = hapusAssignment;

function publishVisitasi(visitasiId) {
    var meta = getEditMeta();
    Swal.fire({
        title: 'Publish Penugasan?',
        text: 'Dosen akan dapat melihat penugasan ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b5de7',
        cancelButtonColor: '#adb5bd',
        confirmButtonText: 'Ya, Publish',
        cancelButtonText: 'Batal',
    }).then(function (result) {
        if (!result.isConfirmed) return;

        $.post({
            url: meta.showUrl.replace('__ID__/show', visitasiId + '/publish'),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    location.reload();
                });
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan.',
                });
            },
        });
    });
}
window.publishVisitasi = publishVisitasi;

function unpublishVisitasi(visitasiId) {
    var meta = getEditMeta();
    Swal.fire({
        title: 'Unpublish Penugasan?',
        text: 'Dosen tidak akan dapat melihat penugasan ini lagi.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#adb5bd',
        confirmButtonText: 'Ya, Unpublish',
        cancelButtonText: 'Batal',
    }).then(function (result) {
        if (!result.isConfirmed) return;

        $.post({
            url: meta.showUrl.replace('__ID__/show', visitasiId + '/unpublish'),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    location.reload();
                });
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan.',
                });
            },
        });
    });
}
window.unpublishVisitasi = unpublishVisitasi;

// ─── Gallery ─────────────────────────────────────────────────────────────────

function deleteImage(visitasiId, imageKey) {
    var baseUrl = getGalleryMeta().baseUrl;
    Swal.fire({
        title: 'Hapus Foto?',
        text: 'Foto ini akan dihapus dari dokumentasi.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3b5de7',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
    }).then(function (result) {
        if (result.isConfirmed) {
            $.ajax({
                url: baseUrl + '/' + visitasiId + '/delete-image/' + imageKey,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (response) {
                    $('.gallery-item[data-key="' + imageKey + '"]').fadeOut(300, function () {
                        $(this).remove();
                    });
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false,
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghapus foto.',
                    });
                },
            });
        }
    });
}
window.deleteImage = deleteImage;

// ─── Document ready inits ────────────────────────────────────────────────────

$(document).ready(function () {
    // Tugaskan modal: select2 + perusahaan change + form submit
    if ($('#id_perusahaan').length && $('#modalTugaskan').length) {
        $('#id_perusahaan').select2({
            placeholder: 'Cari perusahaan...',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalTugaskan'),
        });

        $('#id_perusahaan').on('select2:select', function () {
            handlePerusahaanChange($(this).val());
        });

        $('#id_perusahaan').on('select2:unselecting select2:clear', function () {
            handlePerusahaanChange(null);
        });

        function handlePerusahaanChange(perusahaanId) {
            var visitasiKelompokUrl = getTugaskanMeta().kelompokUrl;

            $('#kelompokContainer, #kelompokEmpty').addClass('d-none');
            $('#tanggalSection').addClass('d-none');
            $('#btnSimpanTugaskan').prop('disabled', true);
            $('#kelompokList').empty();

            if (!perusahaanId) return;

            $('#kelompokLoading').removeClass('d-none');

            $.get(visitasiKelompokUrl, { id_perusahaan: perusahaanId }, function (kelompoks) {
                $('#kelompokLoading').addClass('d-none');

                if (!kelompoks || kelompoks.length === 0) {
                    $('#kelompokEmpty').removeClass('d-none');
                    return;
                }

                var html = '';
                kelompoks.forEach(function (k, i) {
                    html +=
                        '<div class="card border mb-2">' +
                            '<div class="card-body p-3">' +
                                '<input type="hidden" name="kelompoks[' + i + '][id_kelompok]" value="' + k.id + '">' +
                                '<div class="row align-items-center">' +
                                    '<div class="col-md-5">' +
                                        '<div class="fw-semibold">' + k.nama_kelompok + '</div>' +
                                        '<div class="small text-muted">Pembimbing: ' + k.dosen_pembimbing + '</div>' +
                                    '</div>' +
                                    '<div class="col-md-7">' +
                                        '<select name="kelompoks[' + i + '][id_dosen]" class="form-control form-control-sm dosen-visitor-select" required>' +
                                            buildDosenOptions(null) +
                                        '</select>' +
                                        '<small class="text-muted">Pilih dosen visitor</small>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                });

                $('#kelompokList').html(html);

                $('.dosen-visitor-select').each(function () {
                    $(this).select2({
                        placeholder: 'Pilih visitor...',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#modalTugaskan'),
                    });
                });

                $('#kelompokContainer').removeClass('d-none');
                $('#tanggalSection').removeClass('d-none');
                $('#btnSimpanTugaskan').prop('disabled', false);
            }).fail(function (xhr) {
                $('#kelompokLoading').addClass('d-none');
                console.error('AJAX error:', xhr.status, xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal memuat kelompok. Status: ' + xhr.status,
                });
            });
        }

        $('#btnSimpanTugaskan').on('click', function () {
            var allFilled = true;
            $('.dosen-visitor-select').each(function () {
                if (!$(this).val()) {
                    allFilled = false;
                    return false;
                }
            });

            if (!allFilled) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Pilih dosen visitor untuk setiap kelompok.',
                });
                return;
            }

            var $btn = $(this);
            var formData = new FormData($('#formTugaskan')[0]);
            var action = $('#formTugaskan').attr('action');

            $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin me-1"></i> Menyimpan...');

            $.ajax({
                type: 'POST',
                url: action,
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $('#modalTugaskan').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message || 'Visitasi berhasil ditugaskan.',
                        timer: 1500,
                        showConfirmButton: false,
                    }).then(function () {
                        location.reload();
                    });
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html('Simpan');
                    var msg =
                        (xhr.responseJSON && xhr.responseJSON.message) ||
                        'Terjadi kesalahan saat menyimpan.';
                    Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                },
            });
        });
    }

    // Export modal visitasi
    if ($('#modalExportExcelVisitasi').length) {
        $('#modalExportExcelVisitasi').on('show.bs.modal', function () {
            $('#exp_prodi_visitasi, #exp_status_visitasi').val('');
        });

        $('#formExportVisitasi').on('submit', function () {
            var $btn = $('#btnDownloadVisitasi');
            setTimeout(function () {
                $btn
                    .prop('disabled', false)
                    .html('<i class="mdi mdi-download me-1"></i> Download Excel');
            }, 3000);
        });
    }

    // Gallery preview
    if ($('#dokumentasi_visitasi').length) {
        $('#dokumentasi_visitasi').on('change', function (e) {
            var files = e.target.files;
            var preview = $('#previewGallery');
            preview.empty();

            if (files.length > 5) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Maksimal 5 foto per upload.',
                });
                this.value = '';
                return;
            }

            Array.from(files).forEach(function (file) {
                if (file.size > 2048000) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Ukuran File Terlalu Besar',
                        text: 'File ' + file.name + ' melebihi 2MB.',
                    });
                    return;
                }

                var reader = new FileReader();
                reader.onload = function (ev) {
                    var img = $('<img>')
                        .attr('src', ev.target.result)
                        .css({
                            width: '100px',
                            height: '80px',
                            objectFit: 'cover',
                            borderRadius: '4px',
                            border: '1px solid #e0e0e0',
                        });
                    preview.append(img);
                };
                reader.readAsDataURL(file);
            });
        });
    }

    // Detail perusahaan: tombol buka modal input visitasi
    $('#btnInputVisitasi').on('click', function () {
        var meta = document.getElementById('visitasi-detail-meta');
        if (!meta || typeof openInputVisitasi !== 'function') {
            return;
        }
        openInputVisitasi(Number(meta.dataset.id), meta.dataset.status === 'selesai');
    });
});
