$(document).ready(function () {
    const $formAction = $('#form_action');
    const $formPendaftaran = $('#formPendaftaranMagang');

    $formPendaftaran.on('click', 'button[type="submit"][data-form-action]', function () {
        $formAction.val($(this).data('form-action'));
    });

    const $hiddenMulai = $('#mulai_magang');
    const $labelMulai = $('#mulai_magang_label');
    const $picker = $('#mulai_magang_picker');
    const $akhirDisplay = $('#akhir_magang_display');
    const $modalAkhirDisplay = $('#modal_akhir_magang_display');
    const $rentangInfo = $('#rentang_magang_info');
    const durationDays = parseInt($picker.data('duration') || 165, 10);

    const swalBaseOptions = {
        customClass: {
            title: 'fw-bold text-dark',
            htmlContainer: 'swal2-html-container text-muted',
            confirmButton: 'btn btn-primary waves-effect waves-light',
            cancelButton: 'btn btn-secondary waves-effect waves-light',
            actions: 'swal2-actions-gap',
        },
        buttonsStyling: false,
        reverseButtons: true,
    };

    function showSwal(options) {
        return Swal.fire($.extend(true, {}, swalBaseOptions, options));
    }

    function escapeHtml(value) {
        return $('<div>').text(value || '-').html();
    }

    function buildInviteConfirmHtml(mahasiswa) {
        return (
            '<p class="mb-3">Apakah Anda yakin ingin mengirim undangan bergabung ke kelompok Magang?</p>' +
            '<div class="border rounded p-3 bg-light text-start">' +
            '<p class="fw-semibold text-dark mb-1">' +
            escapeHtml(mahasiswa.nama_mhs) +
            '</p>' +
            '<p class="small text-muted mb-0">NIM: ' +
            escapeHtml(mahasiswa.nim) +
            '</p>' +
            '<p class="small text-muted mb-0">Program Studi: ' +
            escapeHtml(mahasiswa.program_studi) +
            '</p>' +
            '</div>'
        );
    }

    function hideInviteModal() {
        const modalEl = document.getElementById('modalInviteAnggota');

        if (!modalEl) {
            return;
        }

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.hide();
    }

    function formatDisplayDate(date) {
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        });
    }

    function formatDisplayDateFromIso(isoDate) {
        return formatDisplayDate(new Date(isoDate + 'T00:00:00'));
    }

    function addDays(isoDate, days) {
        const date = new Date(isoDate + 'T00:00:00');
        date.setDate(date.getDate() + days);
        return date;
    }

    function formatRange(isoDate) {
        if (!isoDate) {
            return '-';
        }

        const start = formatDisplayDateFromIso(isoDate);
        const end = formatDisplayDate(addDays(isoDate, durationDays));

        return start + ' — ' + end;
    }

    function updatePreview(isoDate) {
        const endText = isoDate ? formatDisplayDate(addDays(isoDate, durationDays)) : '';

        $akhirDisplay.val(endText || '');
        $modalAkhirDisplay.text(endText || '-');
        $rentangInfo.text(formatRange(isoDate));
    }

    if ($picker.length) {
        $picker.on('change', function () {
            const value = $(this).val();
            $modalAkhirDisplay.text(value ? formatDisplayDate(addDays(value, durationDays)) : '-');
        });

        $('#btnSimpanMulaiMagang').on('click', function () {
            const value = $picker.val();
            const saveUrl = $(this).data('url');

            if (!value) {
                $picker.focus();
                return;
            }

            if (!saveUrl) {
                return;
            }

            showSwal({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () {
                    Swal.showLoading();
                },
            });

            $.ajax({
                url: saveUrl,
                type: 'POST',
                data: { mulai_magang: value },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    Accept: 'application/json',
                },
                success: function (response) {
                    $hiddenMulai.val(response.mulai_magang || value);
                    $labelMulai.val(response.mulai_magang_label || formatDisplayDateFromIso(value));
                    updatePreview(response.mulai_magang || value);
                    $akhirDisplay.val(response.akhir_magang_label || '');

                    const modalEl = document.getElementById('modalMulaiMagang');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) {
                        modal.hide();
                    }

                    showSwal({
                        icon: 'success',
                        title: 'Tersimpan',
                        text: response.message,
                        confirmButtonText: 'Oke',
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function (xhr) {
                    showSwal({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: xhr.responseJSON?.message || 'Terjadi kesalahan.',
                        confirmButtonText: 'Tutup',
                    });
                },
            });
        });

        $('#modalMulaiMagang').on('show.bs.modal', function () {
            const value = $hiddenMulai.val() || '';
            $picker.val(value);
            $modalAkhirDisplay.text(value ? formatDisplayDate(addDays(value, durationDays)) : '-');
        });

        updatePreview($hiddenMulai.val());
    }

    $('#formPendaftaranMagang').on('submit', function (event) {
        const action = $formAction.val() || 'ajukan';

        if (action === 'ajukan') {
            const $anggotaNote = $('#pendaftaranAnggotaNote');
            if ($anggotaNote.length && $anggotaNote.data('lengkap') === false) {
                event.preventDefault();
                showSwal({
                    icon: 'warning',
                    title: 'Anggota Kelompok Belum Lengkap',
                    text: 'Undang anggota terlebih dahulu hingga jumlah minimal kelompok terpenuhi.',
                });
                return;
            }

            const mulaiTersimpan = $('#mulai_magang_tersimpan').val();
            if (mulaiTersimpan !== '1') {
                event.preventDefault();
                showSwal({
                    icon: 'warning',
                    title: 'Mulai Magang Belum Disimpan',
                    text: 'Simpan tanggal mulai magang terlebih dahulu sebelum mengajukan pendaftaran.',
                });
            }
        }
    });

    const $btnInvite = $('#btnInviteAnggota');
    if ($btnInvite.length) {
        const searchUrl = $btnInvite.data('search-url');
        const inviteUrl = $btnInvite.data('invite-url');
        const $inviteNim = $('#invite_nim');
        const $inviteResult = $('#inviteMahasiswaResult');
        const $inviteError = $('#inviteMahasiswaError');
        const $btnKirim = $('#btnKirimUndangan');
        let selectedMahasiswa = null;

        $btnInvite.on('click', function (e) {
            const mulaiTersimpan = $(this).data('mulai-tersimpan') === 1 || $(this).data('mulai-tersimpan') === '1';
            if (!mulaiTersimpan) {
                e.preventDefault();
                e.stopPropagation();
                showSwal({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silahkan pilih tanggal magang terlebih dahulu.',
                });
                return false;
            }
        });

        function resetInviteForm() {
            $inviteNim.val('');
            $inviteResult.addClass('d-none');
            $inviteError.addClass('d-none').text('');
            $btnKirim.prop('disabled', true);
            selectedMahasiswa = null;
        }

        $('#modalInviteAnggota').on('show.bs.modal', resetInviteForm);

        $('#btnCariMahasiswaInvite').on('click', function () {
            const nim = $inviteNim.val().trim();

            if (!nim) {
                $inviteNim.focus();
                return;
            }

            $inviteError.addClass('d-none').text('');
            $inviteResult.addClass('d-none');
            $btnKirim.prop('disabled', true);
            selectedMahasiswa = null;

            $.ajax({
                url: searchUrl,
                type: 'GET',
                data: { nim: nim },
                headers: {
                    Accept: 'application/json',
                },
                success: function (response) {
                    selectedMahasiswa = response.mahasiswa;
                    $('#inviteMahasiswaNama').text(response.mahasiswa.nama_mhs);
                    $('#inviteMahasiswaNim').text(response.mahasiswa.nim);
                    $('#inviteMahasiswaProdi').text(response.mahasiswa.program_studi);
                    $inviteResult.removeClass('d-none');
                    $btnKirim.prop('disabled', false);
                },
                error: function (xhr) {
                    $inviteError
                        .text(xhr.responseJSON?.message || 'Mahasiswa tidak ditemukan.')
                        .removeClass('d-none');
                },
            });
        });

        $inviteNim.on('keypress', function (event) {
            if (event.which === 13) {
                event.preventDefault();
                $('#btnCariMahasiswaInvite').trigger('click');
            }
        });

        $btnKirim.on('click', function () {
            if (!selectedMahasiswa) {
                return;
            }

            hideInviteModal();

            showSwal({
                title: 'Kirim Undangan',
                html: buildInviteConfirmHtml(selectedMahasiswa),
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Kirim Undangan',
                cancelButtonText: 'Batal',
                focusCancel: true,
            }).then((result) => {
                if (!(result.value || result.isConfirmed)) {
                    return;
                }

                showSwal({
                    title: 'Mengirim Undangan...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: function () {
                        Swal.showLoading();
                    },
                });

                $.ajax({
                    url: inviteUrl,
                    type: 'POST',
                    data: { nim: selectedMahasiswa.nim },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        Accept: 'application/json',
                    },
                    success: function (response) {
                        showSwal({
                            icon: 'success',
                            title: 'Undangan Terkirim',
                            text: response.message,
                            confirmButtonText: 'Oke',
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        showSwal({
                            icon: 'error',
                            title: 'Gagal Mengirim Undangan',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan.',
                            confirmButtonText: 'Tutup',
                        });
                    },
                });
            });
        });
    }

    $(document).on('click', '.dokumen-pendaftaran-trigger', function () {
        const targetId = $(this).attr('data-target');

        if (targetId) {
            document.getElementById(targetId)?.click();
        }
    });

    $(document).on('click', '.dokumen-unduh-admin-prodi-blocked', function (e) {
        e.preventDefault();
        const message = $(this).data('message')
            || 'Silahkan menghadap ke Admin Prodi untuk memvalidasi persyaratan pendaftaran';

        showSwal({
            icon: 'info',
            title: 'Belum tervalidasi Admin Prodi',
            text: message,
            confirmButtonText: 'Mengerti',
        });
    });

    function revokeDokumenBlobUrl($input) {
        const prevBlob = $input.data('blob-url');

        if (prevBlob) {
            URL.revokeObjectURL(prevBlob);
            $input.removeData('blob-url');
        }
    }

    let dokumenAutoSaving = false;

    function showPemberkasanSuccess(message) {
        const $container = $('#pemberkasanSuccessAlert');

        if (!$container.length) {
            return;
        }

        $container.html(
            '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                '<i class="mdi mdi-check-all me-2"></i> ' +
                escapeHtml(message) +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>'
        );
    }

    function showPemberkasanError(message) {
        const $container = $('#pemberkasanSuccessAlert');

        if (!$container.length) {
            return;
        }

        $container.html(
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                '<i class="mdi mdi-block-helper me-2"></i> ' +
                escapeHtml(message) +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>'
        );
    }

    function updateDokumenTriggerButton($row, hasFile) {
        const $trigger = $row.find('.dokumen-pendaftaran-trigger');

        if (hasFile) {
            $trigger
                .removeClass('btn-outline-primary')
                .addClass('btn-outline-success')
                .attr('title', 'Edit Berkas')
                .html('<i class="bx bx-edit"></i> Edit');
        } else {
            $trigger
                .removeClass('btn-outline-success')
                .addClass('btn-outline-primary')
                .attr('title', 'Unggah Berkas')
                .html('<i class="bx bx-upload"></i> Unggah');
        }
    }

    function resetDokumenVerifikasiUi($row, status) {
        const statusMeta = {
            diverifikasi: {
                label: 'Diverifikasi',
                className: 'bg-success-subtle text-success',
            },
            revisi: {
                label: 'Revisi',
                className: 'bg-warning-subtle text-warning',
            },
            belum: {
                label: 'Belum Diverifikasi',
                className: 'bg-secondary-subtle text-secondary',
            },
        };
        const meta = statusMeta[status] || statusMeta.belum;
        const $badge = $row.find('.dokumen-persetujuan-status');

        if ($badge.length) {
            $badge
                .removeClass('bg-success-subtle text-success bg-warning-subtle text-warning bg-secondary-subtle text-secondary')
                .addClass(meta.className)
                .text(meta.label);
        }

        $row.find('.dokumen-pendaftaran-catatan').remove();
        $row.attr('data-verifikasi-status', status || 'belum');
        $row.attr('data-verifikasi-catatan', '');
    }

    function submitPemberkasanForm($input) {
        const form = document.getElementById('formPendaftaranMagang');
        const input = $input instanceof jQuery ? $input[0] : $input;

        if (!form || !input || dokumenAutoSaving || !input.files || !input.files.length) {
            return;
        }

        dokumenAutoSaving = true;

        const formData = new FormData();
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        formData.append('action', 'pemberkasan');
        formData.append(input.name, input.files[0]);

        const $fileInput = $(input);
        const $row = $($fileInput.attr('data-row'));
        const $section = $row.closest('.dokumen-pendaftaran-section');

        $.ajax({
            url: form.getAttribute('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function (response) {
                revokeDokumenBlobUrl($fileInput);
                const selectedName = input.files && input.files[0]
                    ? input.files[0].name
                    : ($fileInput.data('file-name') || '');
                $fileInput.val('');
                $fileInput.data('has-uploaded', '1');
                $fileInput.data('saved-url', response.view_url || '');
                if (response.file_name || selectedName) {
                    const displayName = response.file_name || selectedName;
                    $fileInput.data('file-name', displayName);
                    $row.find('.dokumen-pendaftaran-filename').text('File yang dipilih : ' + displayName);
                }

                $row.find('.dokumen-pendaftaran-lihat')
                    .attr('href', response.view_url || '#')
                    .removeClass('d-none');

                updateDokumenTriggerButton($row, true);
                setDokumenPdfIcon($row, true);
                resetDokumenVerifikasiUi($row, response.status_verifikasi || 'belum');
                if (response.progress) {
                    $section.attr('data-progress-uploaded', response.progress.uploaded);
                    $section.attr('data-progress-total', response.progress.total);
                    if (response.progress.tahap) {
                        $section.attr('data-progress-tahap', response.progress.tahap);
                    }
                }
                updateDokumenAccordionProgress($section);
                showPemberkasanSuccess(response.message || 'Berkas berhasil ditambahkan');
                dokumenAutoSaving = false;
            },
            error: function (xhr) {
                revokeDokumenBlobUrl($fileInput);
                $fileInput.val('');

                const hasUploaded =
                    $fileInput.data('has-uploaded') === 1 || $fileInput.data('has-uploaded') === '1';
                const savedUrl = $fileInput.data('saved-url') || '';
                const savedName = $fileInput.data('file-name') || '';

                if (hasUploaded && savedUrl) {
                    $row.find('.dokumen-pendaftaran-lihat').attr('href', savedUrl).removeClass('d-none');
                    setDokumenPdfIcon($row, true);
                    if (savedName) {
                        $row.find('.dokumen-pendaftaran-filename').text('File yang dipilih : ' + savedName);
                    }
                } else {
                    $row.find('.dokumen-pendaftaran-lihat').attr('href', '#').addClass('d-none');
                    setDokumenPdfIcon($row, false);
                    $row.find('.dokumen-pendaftaran-filename').text('');
                }

                updateDokumenAccordionProgress($section);
                showPemberkasanError(xhr.responseJSON?.message || 'Gagal menyimpan berkas.');
                dokumenAutoSaving = false;
            },
        });
    }

    function setDokumenPdfIcon($row, hasFile) {
        const $icon = $row.find('.dokumen-pdf-icon');

        if (hasFile) {
            $icon.removeClass('text-muted').addClass('text-danger');
        } else {
            $icon.removeClass('text-danger').addClass('text-muted');
        }
    }

    function dokumenInputHasFile(input) {
        const $input = $(input);
        const hasSaved = $input.data('has-uploaded') === 1 || $input.data('has-uploaded') === '1';

        return hasSaved || (input.files && input.files.length > 0);
    }

    function updateDokumenAccordionProgress($section, useServerData) {
        const tahap = $section.attr('data-progress-tahap') || 'tahap_1';
        const $requiredInputs = $section.find(
            '.dokumen-pendaftaran-input[data-required="1"][data-tahap="' + tahap + '"]'
        );
        let uploaded;
        let total;

        if (useServerData || $requiredInputs.length === 0) {
            uploaded = parseInt($section.attr('data-progress-uploaded') || '0', 10);
            total = parseInt($section.attr('data-progress-total') || '0', 10);
        } else {
            total = $requiredInputs.length;
            uploaded = 0;

            $requiredInputs.each(function () {
                if (dokumenInputHasFile(this)) {
                    uploaded++;
                }
            });

            $section.attr('data-progress-uploaded', uploaded);
            $section.attr('data-progress-total', total);
        }

        const percent = total > 0 ? Math.min(Math.round((uploaded / total) * 100), 100) : 0;
        const $accordionItem = $section.closest('.accordion-item');
        const $progress = $accordionItem.find('.accordion-dokumen-progress');
        const $bar = $progress.find('.progress-bar');

        $progress.find('.accordion-dokumen-count').text(uploaded + '/' + total);
        $bar.css('width', percent + '%').attr('aria-valuenow', percent);
        $bar.removeClass('bg-success bg-primary');

        if (percent >= 100) {
            $bar.addClass('bg-success');
        } else if (percent > 0) {
            $bar.addClass('bg-primary');
        }

        syncAjukanPemberkasanButton();
    }

    function syncAjukanPemberkasanButton() {
        syncAjukanButtonByFase('#btnAjukanKelengkapanPemberkasan', 'tahap_1');
        syncAjukanButtonByFase('#btnAjukanPemberkasanTahap2', 'tahap_2');
    }

    function syncAjukanButtonByFase(selector, fase) {
        const $button = $(selector + '[data-toggle-on-complete="1"]');
        const $sections = $('.dokumen-pendaftaran-section');

        if (!$button.length || !$sections.length) {
            return;
        }

        let allComplete = true;
        let hasRelevantSection = false;

        $sections.each(function () {
            const $section = $(this);
            const tahap = $section.attr('data-progress-tahap') || 'tahap_1';

            if (tahap !== fase) {
                return;
            }

            hasRelevantSection = true;
            const uploaded = parseInt($section.attr('data-progress-uploaded') || '0', 10);
            const total = parseInt($section.attr('data-progress-total') || '0', 10);

            if (total === 0 || uploaded < total) {
                allComplete = false;
                return false;
            }
        });

        $button.toggleClass('d-none', !hasRelevantSection || !allComplete);
    }

    $('.dokumen-pendaftaran-section').each(function () {
        const $section = $(this);
        const tahap = $section.attr('data-progress-tahap') || 'tahap_1';
        const hasInputs = $section.find(
            '.dokumen-pendaftaran-input[data-required="1"][data-tahap="' + tahap + '"]'
        ).length > 0;

        updateDokumenAccordionProgress($section, !hasInputs);
    });

    $('.dokumen-pendaftaran-input').each(function () {
        const $input = $(this);
        const hasUploaded = $input.data('has-uploaded') === 1 || $input.data('has-uploaded') === '1';
        updateDokumenTriggerButton($($input.attr('data-row')), hasUploaded);
    });

    $(document).on('change', '.dokumen-pendaftaran-input', function () {
        const $input = $(this);
        const $label = $('#' + $input.attr('data-label'));
        const $row = $($input.attr('data-row'));
        const $section = $row.closest('.dokumen-pendaftaran-section');
        const $lihat = $row.find('.dokumen-pendaftaran-lihat');
        const hasUploaded = $input.data('has-uploaded') === 1 || $input.data('has-uploaded') === '1';
        const savedUrl = $input.data('saved-url') || '';

        revokeDokumenBlobUrl($input);

        if (this.files.length) {
            const file = this.files[0];
            const blobUrl = URL.createObjectURL(file);

            $input.data('blob-url', blobUrl);
            $label.text('File yang dipilih : ' + file.name);
            $lihat.attr('href', blobUrl).removeClass('d-none');
            setDokumenPdfIcon($row, true);
            updateDokumenAccordionProgress($section);
            submitPemberkasanForm($input);

            return;
        }

        $label.text('');

        if (hasUploaded && savedUrl) {
            $lihat.attr('href', savedUrl).removeClass('d-none');
            setDokumenPdfIcon($row, true);
            updateDokumenAccordionProgress($section);

            return;
        }

        $lihat.attr('href', '#').addClass('d-none');
        setDokumenPdfIcon($row, false);
        updateDokumenAccordionProgress($section);
    });

    const $btnAjukanPemberkasan = $('#btnAjukanKelengkapanPemberkasan, #btnAjukanPemberkasanTahap2');

    if ($btnAjukanPemberkasan.length) {
        $btnAjukanPemberkasan.on('click', function () {
            const submitUrl = $(this).data('url');
            const fase = $(this).data('fase') || 'tahap_1';
            const isTahap2 = fase === 'tahap_2';

            if (!submitUrl) {
                return;
            }

            showSwal({
                title: isTahap2 ? 'Ajukan Pemberkasan Tahap Kedua?' : 'Ajukan Kelengkapan Pemberkasan?',
                html:
                    '<p class="mb-3">Apakah Anda yakin ingin mengajukan ' +
                    (isTahap2 ? 'pemberkasan tahap kedua' : 'kelengkapan pemberkasan') +
                    ' kepada Koordinator Magang?</p>' +
                    '<p class="small text-muted mb-0">Jika Anda mengajukan kelengkapan kepada Koordinator Magang, ' +
                    'Anda tidak dapat mengedit berkas Anda sampai keputusan verifikasi dikeluarkan oleh Koordinator Magang.</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Ajukan',
                cancelButtonText: 'Batal',
                focusCancel: true,
            }).then((result) => {
                if (!(result.value || result.isConfirmed)) {
                    return;
                }

                showSwal({
                    title: 'Mengajukan...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: function () {
                        Swal.showLoading();
                    },
                });

                $.ajax({
                    url: submitUrl,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    success: function (response) {
                        showSwal({
                            icon: 'success',
                            title: 'Berhasil Diajukan',
                            text: response.message,
                            confirmButtonText: 'Oke',
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        showSwal({
                            icon: 'error',
                            title: 'Gagal Mengajukan',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan.',
                            confirmButtonText: 'Tutup',
                        });
                    },
                });
            });
        });
    }

    initBatalkanPendaftaran();
    initUndanganKelompokAksi();
});

function initUndanganKelompokAksi() {
    const $btnTerima = $('#btnTerimaUndangan');
    const $btnKirimTolak = $('#btnKirimTolakUndangan');
    const $formTolak = $('#formTolakUndangan');

    if (! $btnTerima.length && ! $formTolak.length) {
        return;
    }

    $btnTerima.on('click', function () {
        const profileLengkap = $(this).data('profile-lengkap') === 1 || $(this).data('profile-lengkap') === '1';
        if (! profileLengkap) {
            const modalEl = document.getElementById('modalLengkapiProfile');
            if (modalEl) {
                new bootstrap.Modal(modalEl).show();
            }
            return;
        }

        const url = $(this).data('url');
        const form = $('<form>', { method: 'POST', action: url });
        form.append($('<input>', { type: 'hidden', name: '_token', value: $('meta[name="csrf-token"]').attr('content') }));
        $('body').append(form);
        form.trigger('submit');
    });

    $btnKirimTolak.on('click', function () {
        const alasan = ($('#alasan_penolakan').val() || '').trim();
        if (alasan.length < 10) {
            Swal.fire({
                icon: 'warning',
                title: 'Alasan belum lengkap',
                text: 'Alasan menolak bergabung minimal 10 karakter.',
                confirmButtonText: 'Tutup',
            });
            return;
        }

        $formTolak.trigger('submit');
    });
}

function initBatalkanPendaftaran() {
    const $btn = $('#btnBatalkanPendaftaran');
    const $form = $('#formBatalkanPendaftaran');
    const $btnKirim = $('#btnKirimPembatalan');
    const modalEl = document.getElementById('modalBatalkanPendaftaran');
    const btnKirimDefaultHtml = $btnKirim.html();

    if (!$btn.length || !$form.length || !$btnKirim.length || !modalEl) {
        return;
    }

    const swalBaseOptions = {
        customClass: {
            title: 'fw-bold text-dark',
            htmlContainer: 'swal2-html-container text-muted',
            confirmButton: 'btn btn-primary waves-effect waves-light',
            cancelButton: 'btn btn-secondary waves-effect waves-light',
            actions: 'swal2-actions-gap',
        },
        buttonsStyling: false,
        reverseButtons: true,
    };

    function showSwal(options) {
        return Swal.fire($.extend(true, {}, swalBaseOptions, options));
    }

    function resetKirimButton() {
        $btnKirim.prop('disabled', false).html(btnKirimDefaultHtml);
    }

    $btn.on('click', function () {
        showSwal({
            icon: 'warning',
            title: 'Batalkan Pendaftaran?',
            text: 'Apakah anda yakin ingin membatalkan pendaftaran?',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak',
            customClass: {
                ...swalBaseOptions.customClass,
                confirmButton: 'btn btn-danger waves-effect waves-light',
            },
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $form[0].reset();
            resetKirimButton();
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        });
    });

    $btnKirim.on('click', function () {
        const alasan = $.trim($('#alasan_pembatalan').val() || '');
        const fileInput = document.getElementById('bukti_file_pembatalan');
        const file = fileInput?.files?.[0];

        if (alasan.length < 10) {
            showSwal({
                icon: 'error',
                title: 'Alasan belum lengkap',
                text: 'Alasan pembatalan minimal 10 karakter.',
                confirmButtonText: 'Tutup',
            });
            return;
        }

        if (!file) {
            showSwal({
                icon: 'error',
                title: 'Bukti wajib diunggah',
                text: 'Silakan unggah bukti JPG atau PDF (maks. 300 KB).',
                confirmButtonText: 'Tutup',
            });
            return;
        }

        if (file.size > 300 * 1024) {
            showSwal({
                icon: 'error',
                title: 'Ukuran file terlalu besar',
                text: 'Ukuran bukti maksimal 300 KB.',
                confirmButtonText: 'Tutup',
            });
            return;
        }

        const formData = new FormData($form[0]);
        const storeUrl = $btn.data('store-url') || $form.attr('action');

        $btnKirim.prop('disabled', true);
        showSwal({
            title: 'Mengirim pengajuan...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function () {
                Swal.showLoading();
            },
        });

        $.ajax({
            url: storeUrl,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    || $form.find('input[name="_token"]').val(),
                Accept: 'application/json',
            },
            success: function (response) {
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) {
                    modal.hide();
                }

                showSwal({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message || 'Pengajuan pembatalan berhasil dikirim.',
                    confirmButtonText: 'Oke',
                }).then(function () {
                    window.location.href = response.redirect_url || window.location.href;
                });
            },
            error: function (xhr) {
                resetKirimButton();

                const message = xhr.responseJSON?.message
                    || Object.values(xhr.responseJSON?.errors || {})[0]?.[0]
                    || 'Gagal mengirim pengajuan pembatalan.';

                showSwal({
                    icon: 'error',
                    title: 'Gagal',
                    text: message,
                    confirmButtonText: 'Tutup',
                });
            },
        });
    });
}

function setujuiPendaftaranMagang(url) {
    const modalEl = document.getElementById('modalPendaftaranMagangReview');
    if (!modalEl) {
        return;
    }

    modalEl.querySelector('form').action = url;
    modalEl.querySelector('.modal-title').innerText = 'Setujui Pengajuan Pendaftaran Magang?';
    modalEl.querySelector('textarea[name="catatan"]').value = '';

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

function tolakPendaftaranMagang(url) {
    const modalEl = document.getElementById('modalPendaftaranMagangReview');
    if (!modalEl) {
        return;
    }

    modalEl.querySelector('form').action = url;
    modalEl.querySelector('.modal-title').innerText = 'Tolak Pengajuan Pendaftaran Magang?';
    modalEl.querySelector('textarea[name="catatan"]').value = '';

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}
