$(function () {
    const $panel = $('#collapsePemberkasanAkhir .accordion-body');
    if (!$panel.length) {
        return;
    }

    const uploadUrl = $panel.data('upload-url');
    const ajukanUrl = $panel.data('ajukan-url');
    const verifikasiUrl = $panel.data('verifikasi-url');
    const csrf = $panel.data('csrf');

    function notify(success, message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: success ? 'success' : 'error',
                title: success ? 'Berhasil' : 'Gagal',
                text: message,
                timer: success ? 1600 : undefined,
                showConfirmButton: !success,
            }).then(function () {
                if (success) {
                    window.location.reload();
                }
            });
            return;
        }

        alert(message);
        if (success) {
            window.location.reload();
        }
    }

    function postForm(url, data, isMultipart) {
        return $.ajax({
            url: url,
            method: 'POST',
            data: data,
            processData: !isMultipart,
            contentType: isMultipart ? false : 'application/x-www-form-urlencoded; charset=UTF-8',
            headers: {
                'X-CSRF-TOKEN': csrf,
            },
        });
    }

    $(document).on('change', '.dokumen-akhir-file', function () {
        const file = this.files && this.files[0];
        if (!file || !uploadUrl) {
            return;
        }

        const $row = $(this).closest('tr');
        const $filename = $row.find('.dokumen-akhir-filename');
        if ($filename.length) {
            $filename.text('File yang dipilih : ' + file.name);
        } else {
            $row.find('.min-w-0').append(
                '<p class="small text-muted mb-0 mt-1 dokumen-akhir-filename text-break">File yang dipilih : ' +
                $('<div>').text(file.name).html() +
                '</p>'
            );
        }

        const formData = new FormData();
        formData.append('id_jenis_dokumen', $row.data('jenis-id'));
        formData.append('dokumen', file);
        formData.append('_token', csrf);

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Mengunggah...',
                allowOutsideClick: false,
                didOpen: function () {
                    Swal.showLoading();
                },
            });
        }

        postForm(uploadUrl, formData, true)
            .done(function (res) {
                notify(!!res.status, res.message || 'Dokumen tersimpan.');
            })
            .fail(function (xhr) {
                const msg = xhr.responseJSON?.message
                    || xhr.responseJSON?.errors?.dokumen?.[0]
                    || 'Gagal mengunggah dokumen.';
                notify(false, msg);
            });
    });

    $(document).on('click', '.btn-simpan-link-akhir', function () {
        const $row = $(this).closest('tr');
        const link = $row.find('.dokumen-akhir-link').val();
        if (!link || !uploadUrl) {
            notify(false, 'URL wajib diisi.');
            return;
        }

        postForm(uploadUrl, {
            _token: csrf,
            id_jenis_dokumen: $row.data('jenis-id'),
            link_url: link,
        }, false)
            .done(function (res) {
                notify(!!res.status, res.message || 'Link tersimpan.');
            })
            .fail(function (xhr) {
                const msg = xhr.responseJSON?.message
                    || xhr.responseJSON?.errors?.link_url?.[0]
                    || 'Gagal menyimpan link.';
                notify(false, msg);
            });
    });

    $('#btnAjukanPemberkasanAkhir').on('click', function () {
        if (!ajukanUrl) {
            return;
        }

        const doAjukan = function () {
            postForm(ajukanUrl, { _token: csrf }, false)
                .done(function (res) {
                    notify(!!res.status, res.message || 'Berhasil diajukan.');
                })
                .fail(function (xhr) {
                    notify(false, xhr.responseJSON?.message || 'Gagal mengajukan.');
                });
        };

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Ajukan pemberkasan akhir?',
                text: 'Pastikan semua dokumen sudah lengkap.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ajukan',
                cancelButtonText: 'Batal',
            }).then(function (result) {
                if (result.isConfirmed) {
                    doAjukan();
                }
            });
            return;
        }

        if (confirm('Ajukan pemberkasan akhir?')) {
            doAjukan();
        }
    });

    initVerifikasiAkhirModal();
    initVerifikasiSemuaBerkasAkhir();
});

function initVerifikasiSemuaBerkasAkhir() {
    $(document).on('click', '#btnVerifikasiSemuaBerkasAkhir', function () {
        const url = $(this).data('url') || $(this).attr('data-url');
        if (!url) {
            return;
        }

        const csrf = $('#collapsePemberkasanAkhir .accordion-body').attr('data-csrf')
            || $('#collapsePemberkasanAkhir .accordion-body').data('csrf')
            || $('meta[name="csrf-token"]').attr('content');

        const run = function () {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Memverifikasi...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: function () {
                        Swal.showLoading();
                    },
                });
            }

            $.ajax({
                url: url,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                success: function (response) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message || 'Semua berkas berhasil diverifikasi.',
                            timer: 1600,
                            showConfirmButton: false,
                        }).then(function () {
                            window.location.reload();
                        });
                    } else {
                        alert(response.message || 'Semua berkas berhasil diverifikasi.');
                        window.location.reload();
                    }
                },
                error: function (xhr) {
                    const message = xhr.responseJSON?.message || 'Gagal memverifikasi semua berkas.';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: message,
                        });
                    } else {
                        alert(message);
                    }
                },
            });
        };

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Verifikasi semua berkas?',
                text: 'Hanya berkas yang belum diverifikasi yang akan disetujui. Berkas berstatus Revisi tidak diubah.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, verifikasi',
                cancelButtonText: 'Batal',
            }).then(function (result) {
                if (result.isConfirmed) {
                    run();
                }
            });
            return;
        }

        if (confirm('Verifikasi semua berkas pemberkasan akhir? Hanya berkas yang belum diverifikasi yang akan disetujui. Berkas berstatus Revisi tidak diubah.')) {
            run();
        }
    });
}

function initVerifikasiAkhirModal() {
    const $modal = $('#modalVerifikasiAkhir');
    const $form = $('#formVerifikasiAkhir');

    if (!$modal.length || !$form.length) {
        return;
    }

    let currentPemberkasanId = null;
    let zoomLevel = 100;
    const canVerifikasiGlobal = String($form.attr('data-can-verifikasi') || '') === '1'
        || $form.data('can-verifikasi') == 1
        || $form.data('can-verifikasi') === '1';
    const saveUrl = $form.attr('data-save-url') || $form.data('save-url') || '';
    const csrf = $('#collapsePemberkasanAkhir .accordion-body').attr('data-csrf')
        || $('#collapsePemberkasanAkhir .accordion-body').data('csrf');

    function setFormVerifikasiEditable(canEdit) {
        $('#verifikasi_akhir_status').prop('disabled', !canEdit);
        $('#verifikasi_akhir_catatan').prop('disabled', !canEdit);
        if (canEdit) {
            $('#btnSimpanVerifikasiAkhir').removeClass('d-none').prop('disabled', false);
        } else {
            $('#btnSimpanVerifikasiAkhir').addClass('d-none').prop('disabled', true);
        }
    }

    function readFlag($el, name) {
        const attrVal = $el.attr('data-' + name);
        if (typeof attrVal !== 'undefined' && attrVal !== false) {
            return String(attrVal) === '1';
        }
        const dataVal = $el.data(name);
        return dataVal == 1 || dataVal === '1' || dataVal === true;
    }

    function setZoom(level) {
        zoomLevel = Math.max(50, Math.min(level, 200));
        const scale = zoomLevel / 100;
        const $iframe = $('#previewDokumenAkhirIframe');
        const $container = $('#previewDokumenAkhirContainer');

        $iframe.css({
            transform: 'scale(' + scale + ')',
            width: (100 / scale) + '%',
            height: (100 / scale) + '%',
        });
        $container.css('overflow', scale === 1 ? 'hidden' : 'auto');
        $('#zoomLevelDokumenAkhir').text(zoomLevel + '%');
    }

    function updateCatatanHint(canEdit) {
        const status = $('#verifikasi_akhir_status').val();
        const $hint = $('#verifikasiAkhirCatatanHint');

        if (!canEdit) {
            $hint.text('Mode lihat saja. Dokumen ini tidak dapat diverifikasi pada tahap ini.');
            return;
        }

        if (status === 'revisi') {
            $hint.text('Catatan wajib diisi jika status Revisi.');
        } else {
            $hint.text('Catatan bersifat opsional jika status Diverifikasi.');
        }
    }

    $(document).on('click', '.btn-detail-verifikasi-akhir', function () {
        const $btn = $(this);
        currentPemberkasanId = String($btn.attr('data-pemberkasan-id') || $btn.data('pemberkasan-id') || '');
        const canEdit = readFlag($btn, 'can-verifikasi') && canVerifikasiGlobal;
        const status = $btn.attr('data-verifikasi-status') || $btn.data('verifikasi-status') || 'belum';
        const catatan = $btn.attr('data-verifikasi-catatan');
        const catatanVal = typeof catatan !== 'undefined' ? catatan : ($btn.data('verifikasi-catatan') || '');
        const viewUrl = $btn.attr('data-view-url') || $btn.data('view-url') || '';

        $('#verifikasi_akhir_pemberkasan_id').val(currentPemberkasanId);
        $('#verifikasi_akhir_nama_dokumen').val($btn.attr('data-doc-nama') || $btn.data('doc-nama') || '');
        $('#verifikasi_akhir_status').val(status === 'revisi' ? 'revisi' : 'diverifikasi');
        $('#verifikasi_akhir_catatan').val(catatanVal);
        $('#previewDokumenAkhirIframe').attr('src', viewUrl);

        setFormVerifikasiEditable(canEdit);
        setZoom(100);
        updateCatatanHint(canEdit);

        const modalEl = document.getElementById('modalVerifikasiAkhir');
        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    });

    $('#verifikasi_akhir_status').on('change', function () {
        updateCatatanHint(!$('#verifikasi_akhir_status').prop('disabled'));
    });

    $('#btnZoomInDokumenAkhir').on('click', function () {
        setZoom(zoomLevel + 10);
    });

    $('#btnZoomOutDokumenAkhir').on('click', function () {
        setZoom(zoomLevel - 10);
    });

    $modal.on('hidden.bs.modal', function () {
        $('#previewDokumenAkhirIframe').attr('src', '').css({
            transform: '',
            width: '',
            height: '',
        });
        $('#previewDokumenAkhirContainer').css('overflow', 'hidden');
        currentPemberkasanId = null;
        zoomLevel = 100;
        $('#zoomLevelDokumenAkhir').text('100%');
    });

    $('#btnSimpanVerifikasiAkhir').on('click', function () {
        if (!canVerifikasiGlobal || !saveUrl) {
            return;
        }

        const pemberkasanId = $('#verifikasi_akhir_pemberkasan_id').val();
        const status = $('#verifikasi_akhir_status').val();
        const catatan = $('#verifikasi_akhir_catatan').val().trim();

        if (!pemberkasanId) {
            return;
        }

        if (status === 'revisi' && catatan === '') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Catatan Wajib',
                    text: 'Catatan wajib diisi untuk dokumen yang direvisi.',
                });
            } else {
                alert('Catatan wajib diisi untuk dokumen yang direvisi.');
            }
            $('#verifikasi_akhir_catatan').focus();
            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                didOpen: function () {
                    Swal.showLoading();
                },
            });
        }

        $.ajax({
            url: saveUrl,
            method: 'POST',
            data: {
                _token: csrf,
                id_pemberkasan: pemberkasanId,
                status: status,
                catatan: catatan,
            },
            headers: {
                'X-CSRF-TOKEN': csrf,
            },
        })
            .done(function (res) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalVerifikasiAkhir'));
                if (modal) {
                    modal.hide();
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message || 'Verifikasi tersimpan.',
                        timer: 1600,
                        showConfirmButton: false,
                    }).then(function () {
                        window.location.reload();
                    });
                } else {
                    alert(res.message || 'Verifikasi tersimpan.');
                    window.location.reload();
                }
            })
            .fail(function (xhr) {
                const msg = xhr.responseJSON?.message || 'Gagal menyimpan verifikasi.';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: msg,
                    });
                } else {
                    alert(msg);
                }
            });
    });
}
