function setujuiPendaftaranMagang(url) {
    const modalEl = document.getElementById('myModal');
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
    const modalEl = document.getElementById('myModal');
    if (!modalEl) {
        return;
    }

    modalEl.querySelector('form').action = url;
    modalEl.querySelector('.modal-title').innerText = 'Tolak Pengajuan Pendaftaran Magang?';
    modalEl.querySelector('textarea[name="catatan"]').value = '';

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

function setujuiPendaftaranMagangDetail(url) {
    const modalEl = document.getElementById('modalPendaftaranMagangReview');
    if (!modalEl) {
        return;
    }

    modalEl.querySelector('form').action = url;
    modalEl.querySelector('.modal-title').innerText = 'Setujui Pendaftaran?';
    modalEl.querySelector('textarea[name="catatan"]').value = '';

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

function tolakPendaftaranMagangDetail(url) {
    const modalEl = document.getElementById('modalPendaftaranMagangReview');
    if (!modalEl) {
        return;
    }

    modalEl.querySelector('form').action = url;
    modalEl.querySelector('.modal-title').innerText = 'Tolak Pendaftaran?';
    modalEl.querySelector('textarea[name="catatan"]').value = '';

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

$(document).ready(function () {
    const $mulaiPicker = $('#admin_mulai_magang_picker');
    const $akhirPicker = $('#admin_akhir_magang_picker');
    const $btnSimpanRentang = $('#btnSimpanRentangMagangAdmin');

    if ($mulaiPicker.length && $akhirPicker.length && $btnSimpanRentang.length) {
        const $hiddenMulai = $('#admin_mulai_magang');
        const $hiddenAkhir = $('#admin_akhir_magang');
        const $labelMulai = $('#admin_mulai_magang_label');
        const $labelAkhir = $('#admin_akhir_magang_label');
        const $rentangInfo = $('#rentang_magang_info');

        function formatDisplayDateFromIso(isoDate) {
            return new Date(isoDate + 'T00:00:00').toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            });
        }

        function expandPickerBounds(isoDate) {
            if (!isoDate) {
                return;
            }

            const currentMin = $mulaiPicker.attr('min');
            const currentMax = $mulaiPicker.attr('max');

            if (!currentMin || isoDate < currentMin) {
                $mulaiPicker.attr('min', isoDate);
                $akhirPicker.attr('min', isoDate);
            }

            if (!currentMax || isoDate > currentMax) {
                $mulaiPicker.attr('max', isoDate);
                $akhirPicker.attr('max', isoDate);
            }
        }

        $('#modalRentangMagangAdmin').on('show.bs.modal', function () {
            const mulai = $hiddenMulai.val() || '';
            const akhir = $hiddenAkhir.val() || '';

            // Pastikan nilai tersimpan (bisa di luar rentang periode) tetap bisa dipilih.
            expandPickerBounds(mulai);
            expandPickerBounds(akhir);

            $mulaiPicker.val(mulai);
            $akhirPicker.val(akhir);
        });

        $btnSimpanRentang.on('click', function () {
            const mulai = $mulaiPicker.val();
            const akhir = $akhirPicker.val();
            const saveUrl = $(this).data('url');

            if (!mulai || !akhir) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tanggal Belum Lengkap',
                        text: 'Isi tanggal mulai dan akhir magang terlebih dahulu.',
                    });
                }
                if (!mulai) {
                    $mulaiPicker.focus();
                } else {
                    $akhirPicker.focus();
                }
                return;
            }

            if (akhir < mulai) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tanggal Tidak Valid',
                        text: 'Tanggal akhir magang harus sama atau setelah tanggal mulai.',
                    });
                }
                $akhirPicker.focus();
                return;
            }

            if (!saveUrl) {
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

            $.ajax({
                url: saveUrl,
                type: 'POST',
                data: {
                    mulai_magang: mulai,
                    akhir_magang: akhir,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    Accept: 'application/json',
                },
                success: function (response) {
                    $hiddenMulai.val(response.mulai_magang || mulai);
                    $hiddenAkhir.val(response.akhir_magang || akhir);
                    $labelMulai.val(response.mulai_magang_label || formatDisplayDateFromIso(mulai));
                    $labelAkhir.val(response.akhir_magang_label || formatDisplayDateFromIso(akhir));

                    if ($rentangInfo.length) {
                        $rentangInfo.text(response.rentang_magang || '-');
                    }

                    const modalEl = document.getElementById('modalRentangMagangAdmin');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) {
                        modal.hide();
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan',
                            text: response.message,
                            confirmButtonText: 'Oke',
                        }).then(function () {
                            window.location.reload();
                        });
                    } else {
                        window.location.reload();
                    }
                },
                error: function (xhr) {
                    const message = xhr.responseJSON?.message || 'Gagal menyimpan rentang magang.';

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: message,
                            confirmButtonText: 'Oke',
                        });
                    } else {
                        alert(message);
                    }
                },
            });
        });
    }

    initVerifikasiPemberkasanKoordinator();
    initVerifikasiSemuaBerkas();
    initPlottingDosenPembimbing();

    const $tabs = $('#pendaftaranMagangStatusTabs');
    const $table = $('#datatable');

    if (!$tabs.length || !$table.length) {
        return;
    }

    function placeStatusTabsBelowSearch() {
        const $wrapper = $table.closest('.dataTables_wrapper');

        if (!$wrapper.length) {
            return;
        }

        const $topRow = $wrapper.children('.row').first();

        if ($topRow.length) {
            $tabs.removeClass('d-none').insertAfter($topRow).addClass('mb-3 mt-2');
        }
    }

    if ($.fn.DataTable.isDataTable($table)) {
        placeStatusTabsBelowSearch();
    } else {
        $table.on('init.dt', placeStatusTabsBelowSearch);
    }
});

function initPlottingDosenPembimbing() {
    const $form = $('#formPlottingDosenPembimbing');
    const $modal = $('#modalPlottingDosenPembimbing');
    const $namaInput = $('#nama_dosen_pembimbing');
    const $idInput = $('#id_dosen_pembimbing');
    const $dosenList = $('#dosen_pembimbing_list');

    if (!$form.length) {
        return;
    }

    let selectedSisa = 0;

    function filterDosenList() {
        const keyword = ($namaInput.val() || '').toLowerCase().trim();
        let visible = 0;

        $dosenList.find('.dosen-pembimbing-item').each(function () {
            const nama = String($(this).data('nama') || '').toLowerCase();
            const cocok = !keyword || nama.includes(keyword);
            $(this).toggleClass('d-none', !cocok);
            if (cocok) {
                visible++;
            }
        });

        $('#dosen_pembimbing_empty').toggleClass('d-none', visible > 0);
    }

    function clearDosenSelection(keepNama) {
        $idInput.val('');
        selectedSisa = 0;
        if (!keepNama) {
            $namaInput.val('');
        }
    }

    $namaInput.on('focus input click', function () {
        // Mengetik ulang setelah pilih = batalkan pilihan sampai diklik lagi dari daftar
        if ($idInput.val()) {
            const selectedNama = String(
                $dosenList.find('.dosen-pembimbing-item[data-id="' + $idInput.val() + '"]').data('nama') || ''
            );
            if (($namaInput.val() || '') !== selectedNama) {
                clearDosenSelection(true);
            }
        }

        filterDosenList();
        $dosenList.addClass('show');
    });

    $dosenList.on('click', '.dosen-pembimbing-item:not(.disabled)', function () {
        const $item = $(this);
        $idInput.val($item.data('id') || '');
        $namaInput.val($item.data('nama') || '');
        selectedSisa = parseInt($item.data('sisa') || '0', 10);
        $dosenList.removeClass('show');
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#nama_dosen_pembimbing, #dosen_pembimbing_list').length) {
            $dosenList.removeClass('show');
        }
    });

    $modal.on('hidden.bs.modal', function () {
        clearDosenSelection(false);
        $dosenList.removeClass('show');
        filterDosenList();
    });

    $form.on('submit', function (e) {
        e.preventDefault();

        const idDosen = $idInput.val();

        if (!idDosen) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Dosen Belum Dipilih',
                    text: 'Ketik nama lalu pilih dosen dari daftar yang muncul.',
                });
            }
            $namaInput.focus();
            return;
        }

        const needed = parseInt($form.data('jumlah-anggota') || '1', 10);

        if (selectedSisa < needed) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Kuota Tidak Cukup',
                    text: 'Sisa kuota dosen tidak mencukupi untuk jumlah anggota kelompok.',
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

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function (response) {
                const modalEl = document.getElementById('modalPlottingDosenPembimbing');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) {
                    modal.hide();
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message || 'Dosen pembimbing berhasil ditetapkan.',
                        confirmButtonText: 'Oke',
                    }).then(function () {
                        window.location.href = response.redirect_url || window.location.href;
                    });
                } else {
                    window.location.href = response.redirect_url || window.location.href;
                }
            },
            error: function (xhr) {
                const message = xhr.responseJSON?.message || 'Gagal menetapkan dosen pembimbing.';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: message,
                        confirmButtonText: 'Oke',
                    });
                } else {
                    alert(message);
                }
            },
        });
    });
}

function initVerifikasiSemuaBerkas() {
    $(document).on('click', '#btnVerifikasiSemuaBerkas', function () {
        const url = $(this).data('url');
        if (!url) {
            return;
        }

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
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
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
                            confirmButtonText: 'Oke',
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

        if (confirm('Verifikasi semua berkas tahap ini? Hanya berkas yang belum diverifikasi yang akan disetujui. Berkas berstatus Revisi tidak diubah.')) {
            run();
        }
    });
}

function initVerifikasiPemberkasanKoordinator() {
    const $modal = $('#modalVerifikasiDokumen');
    const $form = $('#formVerifikasiDokumen');

    if (!$modal.length) {
        return;
    }

    const verifikasiState = {};
    let currentPemberkasanId = null;
    let zoomLevel = 100;
    const canVerifikasiGlobal = $form.data('can-verifikasi') == 1
        || $form.data('can-verifikasi') === '1';
    const saveUrl = $form.data('save-url') || '';

    function setFormVerifikasiEditable(canEdit) {
        $('#verifikasi_status').prop('disabled', !canEdit);
        $('#verifikasi_catatan').prop('disabled', !canEdit);
        $('#btnSimpanVerifikasiDokumen').toggleClass('d-none', !canEdit);
    }

    function collectInitialState() {
        $('.dokumen-pendaftaran-detail-koordinator').each(function () {
            const id = String($(this).data('pemberkasan-id'));
            verifikasiState[id] = {
                id: parseInt(id, 10),
                status_verifikasi: $(this).data('verifikasi-status') || 'belum',
                catatan: $(this).data('verifikasi-catatan') || '',
            };
        });
    }

    function updateIndicator(pemberkasanId, status) {
        const $badge = $('.dokumen-persetujuan-status[data-pemberkasan-id="' + pemberkasanId + '"]');

        if (!$badge.length) {
            return;
        }

        $badge.removeClass(
            'bg-secondary-subtle text-secondary bg-warning-subtle text-warning bg-success-subtle text-success'
        );

        if (status === 'diverifikasi') {
            $badge.addClass('bg-success-subtle text-success').text('Diverifikasi');
        } else if (status === 'revisi') {
            $badge.addClass('bg-warning-subtle text-warning').text('Revisi');
        } else {
            $badge.addClass('bg-secondary-subtle text-secondary').text('Belum Diverifikasi');
        }
    }

    function syncDetailButtons(pemberkasanId, status, catatan) {
        $('.dokumen-pendaftaran-detail-koordinator[data-pemberkasan-id="' + pemberkasanId + '"]')
            .data('verifikasi-status', status)
            .data('verifikasi-catatan', catatan)
            .attr('data-verifikasi-status', status)
            .attr('data-verifikasi-catatan', catatan);
    }

    function setZoom(level) {
        zoomLevel = Math.max(50, Math.min(level, 200));
        const scale = zoomLevel / 100;
        const $iframe = $('#previewDokumenIframe');
        const $container = $('#previewDokumenContainer');

        $iframe.css({
            transform: 'scale(' + scale + ')',
            width: (100 / scale) + '%',
            height: (100 / scale) + '%',
        });
        $container.css('overflow', scale === 1 ? 'hidden' : 'auto');
        $('#zoomLevelDokumen').text(zoomLevel + '%');
    }

    function updateCatatanHint(canEdit) {
        const status = $('#verifikasi_status').val();
        const $hint = $('#verifikasiCatatanHint');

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

    collectInitialState();

    $(document).on('click', '.dokumen-pendaftaran-detail-koordinator', function () {
        const $btn = $(this);
        currentPemberkasanId = String($btn.data('pemberkasan-id'));
        const canEdit = ($btn.data('can-verifikasi') == 1 || $btn.data('can-verifikasi') === '1')
            && canVerifikasiGlobal;
        const state = verifikasiState[currentPemberkasanId] || {
            id: parseInt(currentPemberkasanId, 10),
            status_verifikasi: $btn.data('verifikasi-status') || 'belum',
            catatan: $btn.data('verifikasi-catatan') || '',
        };

        $('#verifikasi_pemberkasan_id').val(currentPemberkasanId);
        $('#verifikasi_nama_dokumen').val($btn.data('doc-nama') || '');
        $('#verifikasi_status').val(
            state.status_verifikasi === 'revisi' ? 'revisi' : 'diverifikasi'
        );
        $('#verifikasi_catatan').val(state.catatan || '');
        $('#previewDokumenIframe').attr('src', $btn.data('view-url') || '');

        setFormVerifikasiEditable(canEdit);
        setZoom(100);
        updateCatatanHint(canEdit);

        const modalEl = document.getElementById('modalVerifikasiDokumen');
        if (!modalEl) {
            return;
        }

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    });

    $('#verifikasi_status').on('change', function () {
        updateCatatanHint(!$('#verifikasi_status').prop('disabled'));
    });

    $('#btnZoomInDokumen').on('click', function () {
        setZoom(zoomLevel + 10);
    });

    $('#btnZoomOutDokumen').on('click', function () {
        setZoom(zoomLevel - 10);
    });

    $modal.on('hidden.bs.modal', function () {
        $('#previewDokumenIframe').attr('src', '').css({
            transform: '',
            width: '',
            height: '',
        });
        $('#previewDokumenContainer').css('overflow', 'hidden');
        currentPemberkasanId = null;
        zoomLevel = 100;
        $('#zoomLevelDokumen').text('100%');
    });

    if (!canVerifikasiGlobal || !saveUrl) {
        return;
    }

    $('#btnSimpanVerifikasiDokumen').on('click', function () {
        const pemberkasanId = $('#verifikasi_pemberkasan_id').val();
        const status = $('#verifikasi_status').val();
        const catatan = $('#verifikasi_catatan').val().trim();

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

            $('#verifikasi_catatan').focus();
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

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: {
                dokumen: [
                    {
                        id: parseInt(pemberkasanId, 10),
                        status_verifikasi: status,
                        catatan: catatan,
                    },
                ],
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function (response) {
                verifikasiState[pemberkasanId] = {
                    id: parseInt(pemberkasanId, 10),
                    status_verifikasi: status,
                    catatan: catatan,
                };

                updateIndicator(pemberkasanId, status);
                syncDetailButtons(pemberkasanId, status, catatan);

                const modal = bootstrap.Modal.getInstance(document.getElementById('modalVerifikasiDokumen'));
                if (modal) {
                    modal.hide();
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan',
                        text: response.message || 'Verifikasi dokumen berhasil disimpan.',
                        timer: 1600,
                        showConfirmButton: false,
                    });
                }
            },
            error: function (xhr) {
                const message = xhr.responseJSON?.message || 'Gagal menyimpan verifikasi dokumen.';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: message,
                        confirmButtonText: 'Oke',
                    });
                } else {
                    alert(message);
                }
            },
        });
    });
}
