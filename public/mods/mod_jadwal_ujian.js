let ujianIdForEdit = null;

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

function tambahData() {
    ujianIdForEdit = null;
    $('#myModalLabel').text('Tambah Pengajuan Jadwal Ujian');
    $('#myFormulir')[0].reset();
    $('#myModal').modal('show');
}

function editData(id, urlShow) {
    ujianIdForEdit = id;

    $.ajax({
        type: 'GET',
        url: urlShow,
        success: function(response) {
            $('#myModalEditLabel').text('Edit Pengajuan Jadwal Ujian');
            $('#myFormulirEdit').attr('action', `${BASE_URL}/apps/jadwal-ujian/${id}/update`);
            $('#edit_judul_laporan_magang').val(response.magang?.judul_laporan_magang || '');

            if (response.dokumen_laporan) {
                $('#preview_edit_dokumen').html(
                    `<div class="alert alert-info"><strong>Link saat ini:</strong> <a href="${response.dokumen_url}" target="_blank" rel="noopener noreferrer">${response.dokumen_laporan}</a></div>`
                );
            } else {
                $('#preview_edit_dokumen').html('');
            }

            $('#myModalEdit').modal('show');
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
            const tanggalPengajuan = new Date(response.tanggal_pengajuan).toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            const statusBadge = response.status === 'diajukan' 
                ? '<span class="badge bg-warning">Diajukan</span>'
                : response.status === 'dijadwalkan'
                ? '<span class="badge bg-success">Dijadwalkan</span>'
                : response.status === 'selesai'
                ? '<span class="badge bg-info">Selesai</span>'
                : '<span class="badge bg-danger">Dibatalkan</span>';

            const dokumentasiHtml = response.dokumen_url
                ? `<a href="${response.dokumen_url}" target="_blank" class="btn btn-sm btn-info"><i class="mdi mdi-file-document"></i> Lihat Dokumen</a>`
                : '<span class="text-muted">Tidak ada dokumen</span>';

            const tanggalUjian = response.tanggal_ujian 
                ? new Date(response.tanggal_ujian).toLocaleDateString('id-ID', {
                    year: 'numeric', month: 'long', day: 'numeric',
                    hour: '2-digit', minute: '2-digit'
                  })
                : '-';

            $('#detail_nama').text(response.magang?.mahasiswa?.nama_mhs || '-');
            $('#detail_nim').text(response.magang?.mahasiswa?.nim || '-');
            $('#detail_judul').text(response.magang?.judul_laporan_magang || '-');
            $('#detail_tanggal_pengajuan').text(tanggalPengajuan);
            $('#detail_status').html(statusBadge);
            $('#detail_tanggal_ujian').text(tanggalUjian);
            $('#detail_tempat_ujian').text(response.tempat_ujian || '-');
            $('#detail_dokumen').html(dokumentasiHtml);

            if (response.catatan_dosen) {
                $('#detail_catatan_dosen').text(response.catatan_dosen);
                $('#detail_catatan_container').show();
            } else {
                $('#detail_catatan_container').hide();
            }

            $('#myModalDetail').modal('show');
        },
        error: function(xhr) {
            handleAjaxError(xhr, 'Terjadi kesalahan saat mengambil data.');
        }
    });
}

function hapusUjian(id, url) {
    confirmAction({
        title: 'Hapus Pengajuan?',
        message: 'Pengajuan jadwal ujian ini akan dihapus secara <strong>permanen</strong> dan tidak dapat dikembalikan.',
        icon: 'warning',
        confirmText: 'Ya, Hapus!',
        confirmColor: '#d33',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Pengajuan berhasil dihapus.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat menghapus pengajuan.');
                }
            });
        }
    });
}

function validateUjian(id, url) {
    $.ajax({
        type: 'GET',
        url: `${BASE_URL}/apps/jadwal-ujian/${id}/api`,
        success: function(response) {
            $('#myFormulirValidasi').attr('action', url);
            $('#tanggal_ujian').val('');
            $('#tempat_ujian').val('');
            $('#catatan_dosen').val('');
            $('#myModalValidasi').modal('show');
        },
        error: function(xhr) {
            handleAjaxError(xhr, 'Terjadi kesalahan saat membuka form validasi.');
        }
    });
}

function cancelUjian(id, url) {
    confirmAction({
        title: 'Batalkan Jadwal Ujian?',
        message: 'Jadwal ujian yang telah dijadwalkan akan dibatalkan. Mahasiswa akan diberitahu.',
        icon: 'warning',
        confirmText: 'Ya, Batalkan!',
        confirmColor: '#ff9800',
        onConfirm: function() {
            window.location.href = url;
        }
    });
}

function mulaiRevisi(id, url) {
    confirmAction({
        title: 'Mulai Proses Revisi?',
        message: 'Status ujian akan berubah menjadi <strong>Revisi</strong>.<br><small class="text-muted">Hasil ujian akan ditentukan otomatis saat nilai diinput.</small>',
        icon: 'question',
        confirmText: 'Ya, Mulai!',
        confirmColor: '#fd7e14',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    // Redirect langsung ke tab revisi
                    window.location.href = response.redirect_url;
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat memulai revisi.');
                }
            });
        }
    });
}

function tampilkanRowInput() {
    $('#row-input').show();
    $('#btnTambahRevisi').hide();
    $('#input-halaman').focus();
}

function batalkanRowInput() {
    $('#row-input').hide();
    $('#btnTambahRevisi').show();
    $('#input-halaman').val('');
    $('#input-catatan').val('');
}

function simpanRevisiInline(url) {
    const halaman = $('#input-halaman').val().trim();
    const catatan = $('#input-catatan').val().trim();

    if (!halaman) {
        Swal.fire('Perhatian', 'Nomor halaman wajib diisi.', 'warning');
        $('#input-halaman').focus();
        return;
    }
    if (catatan.length < 5) {
        Swal.fire('Perhatian', 'Catatan revisi minimal 5 karakter.', 'warning');
        $('#input-catatan').focus();
        return;
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            halaman: halaman,
            catatan_revisi: catatan,
        },
        success: function(response) {
            showNotification(response.message || 'Revisi berhasil ditambahkan!', 'success', true);
        },
        error: function(xhr) {
            handleAjaxError(xhr, 'Terjadi kesalahan saat menyimpan revisi.');
        }
    });
}

function setujuiRevisi(url, currentStatus) {
    const isApproved = currentStatus === 'disetujui';
    confirmAction({
        title: isApproved ? 'Batalkan Persetujuan?' : 'Setujui Revisi?',
        message: isApproved
            ? 'Status revisi akan dikembalikan menjadi <strong>Menunggu</strong>.'
            : 'Revisi ini akan ditandai sebagai <strong>Disetujui</strong>.',
        icon: 'question',
        confirmText: isApproved ? 'Ya, Batalkan!' : 'Ya, Setujui!',
        confirmColor: isApproved ? '#ffc107' : '#28a745',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Status revisi berhasil diubah.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat mengubah status revisi.');
                }
            });
        }
    });
}

function hapusRevisi(url) {
    confirmAction({
        title: 'Hapus Revisi?',
        message: 'Catatan revisi ini akan dihapus <strong>permanen</strong>.',
        icon: 'warning',
        confirmText: 'Ya, Hapus!',
        confirmColor: '#d33',
        onConfirm: function() {
            $.ajax({
                type: 'GET',
                url: url,
                success: function(response) {
                    showNotification(response.message || 'Revisi berhasil dihapus.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat menghapus revisi.');
                }
            });
        }
    });
}

function publishRevisi(url) {
    confirmAction({
        title: 'Publish Surat Revisi?',
        message: 'Surat revisi akan dipublish. Mahasiswa dapat mencetak surat revisi setelah ini.',
        icon: 'question',
        confirmText: 'Ya, Publish!',
        confirmColor: '#3085d6',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Surat revisi berhasil dipublish!', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat publish.');
                }
            });
        }
    });
}

function unpublishRevisi(url) {
    confirmAction({
        title: 'Batalkan Publish?',
        message: 'Status akan kembali ke <strong>Revisi</strong> dan mahasiswa tidak bisa mencetak surat revisi lagi.',
        icon: 'warning',
        confirmText: 'Ya, Batalkan!',
        confirmColor: '#d33',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Publish berhasil dibatalkan.', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat membatalkan publish.');
                }
            });
        }
    });
}

function approveKoordinator(url) {
    confirmAction({
        title: 'Setujui Surat Permohonan?',
        message: 'Anda akan menyetujui surat permohonan ujian ini sebagai Koordinator Magang. Setelah disetujui, surat dapat dicetak.',
        icon: 'question',
        confirmText: 'Ya, Setujui!',
        confirmColor: '#28a745',
        onConfirm: function() {
            $.ajax({
                type: 'POST',
                url: url,
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    showNotification(response.message || 'Surat permohonan berhasil disetujui!', 'success', true);
                },
                error: function(xhr) {
                    handleAjaxError(xhr, 'Terjadi kesalahan saat menyetujui.');
                }
            });
        }
    });
}

function rejectUjian(id, url) {
    confirmAction({
        title: 'Tolak Pengajuan?',
        message: 'Pengajuan jadwal ujian ini akan ditolak dan statusnya menjadi dibatalkan.',
        icon: 'warning',
        confirmText: 'Ya, Tolak!',
        confirmColor: '#d33',
        onConfirm: function() {
            window.location.href = url;
        }
    });
}

function editSchedule(id, urlShow) {
    $.ajax({
        type: 'GET',
        url: urlShow,
        success: function(response) {
            $('#myFormulirEditSchedule').attr('action', `${BASE_URL}/apps/jadwal-ujian/${id}/update-schedule`);
            
            if (response.tanggal_ujian) {
                const datetime = new Date(response.tanggal_ujian);
                const year = datetime.getFullYear();
                const month = String(datetime.getMonth() + 1).padStart(2, '0');
                const day = String(datetime.getDate()).padStart(2, '0');
                const hours = String(datetime.getHours()).padStart(2, '0');
                const minutes = String(datetime.getMinutes()).padStart(2, '0');
                $('#edit_tanggal_ujian').val(`${year}-${month}-${day}T${hours}:${minutes}`);
            }
            
            $('#edit_tempat_ujian').val(response.tempat_ujian || '');
            $('#edit_catatan_dosen').val(response.catatan_dosen || '');
            
            $('#myModalEditSchedule').modal('show');
        },
        error: function(xhr) {
            handleAjaxError(xhr, 'Terjadi kesalahan saat membuka form edit jadwal.');
        }
    });
}


$(document).ready(function() {

    // ─── Cascading filter modal export excel jadwal ujian ───────────────────
    var ujianFilterMeta = document.getElementById('jadwal-ujian-filter-meta');
    if (ujianFilterMeta) {
        var urlFilterDosen = ujianFilterMeta.dataset.urlDosen;

        function setHint($el, text) {
            $el.text(text ? '(' + text + ')' : '');
        }

        // Prodi berubah → reload dosen
        $('#exp_prodi_ujian').on('change', function() {
            var idProdi = $(this).val();

            $.ajax({
                url: urlFilterDosen,
                data: { id_program_studi: idProdi },
                success: function(data) {
                    var currentVal = $('#exp_dosen_ujian').val();
                    $('#exp_dosen_ujian').empty().append('<option value="">-- Semua Dosen --</option>');
                    $.each(data, function(i, item) {
                        $('#exp_dosen_ujian').append($('<option>', { value: item.id, text: item.nama_dosen }));
                    });
                    if ($('#exp_dosen_ujian').find('option[value="' + currentVal + '"]').length) {
                        $('#exp_dosen_ujian').val(currentVal);
                    }
                    setHint($('#label_exp_dosen_ujian_hint'), idProdi ? 'dari prodi dipilih' : '');
                }
            });
        });

        // Reset saat modal dibuka ulang
        $('#modalExportExcelJadwalUjian').on('show.bs.modal', function() {
            $('#exp_prodi_ujian, #exp_dosen_ujian, #exp_status_ujian').val('');
            setHint($('#label_exp_dosen_ujian_hint'), '');
        });

        // Reset tombol Download setelah export
        $('#formExportJadwalUjian').on('submit', function() {
            var $btn = $('#btnDownloadJadwalUjian');
            setTimeout(function() {
                $btn.prop('disabled', false).html('<i class="mdi mdi-download me-1"></i> Download Excel');
            }, 3000);
        });
    }
    // ────────────────────────────────────────────────────────────────────────

    $('#myFormulir').on('submit', function(e) {
        e.preventDefault();

        const $btn = $('#btnSimpanPengajuan');
        const formData = new FormData(this);
        const action = $(this).attr('action');

        $.ajax({
            type: 'POST',
            url: action,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#myModal').modal('hide');
                showNotification(response.message || 'Pengajuan berhasil disimpan.', 'success', true);
            },
            error: function(xhr) {
                // Reset tombol agar bisa diklik ulang
                $btn.prop('disabled', false).html('Simpan');
                handleAjaxError(xhr, 'Terjadi kesalahan.');
            }
        });
    });

    $('#myFormulirEdit').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const action = $(this).attr('action');
        const $btn = $('#myModalEdit').find('button[type="submit"]');

        $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            type: 'POST',
            url: action,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#myModalEdit').modal('hide');
                showNotification(response.message || 'Pengajuan berhasil diupdate.', 'success', true);
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('Simpan Perubahan');
                handleAjaxError(xhr, 'Terjadi kesalahan.');
            }
        });
    });

    $('#myFormulirEditSchedule').on('submit', function(e) {
        e.preventDefault();

        const $btn = $('#btnEditSchedule');
        const action = $(this).attr('action');
        const formData = {
            tanggal_ujian: $('#edit_tanggal_ujian').val(),
            tempat_ujian: $('#edit_tempat_ujian').val(),
            catatan_dosen: $('#edit_catatan_dosen').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        $.ajax({
            type: 'POST',
            url: action,
            data: formData,
            success: function(response) {
                $('#myModalEditSchedule').modal('hide');
                showNotification(response.message || 'Jadwal ujian berhasil diperbarui.', 'success', true);
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('Perbarui Jadwal');
                handleAjaxError(xhr, 'Terjadi kesalahan saat memperbarui jadwal.');
            }
        });
    });

    $('#myFormulirValidasi').on('submit', function(e) {
        e.preventDefault();

        const $btn = $('#btnValidasiUjian');
        const action = $(this).attr('action');
        const formData = {
            tanggal_ujian: $('#tanggal_ujian').val(),
            tempat_ujian: $('#tempat_ujian').val(),
            catatan_dosen: $('#catatan_dosen').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        $.ajax({
            type: 'POST',
            url: action,
            data: formData,
            success: function(response) {
                $('#myModalValidasi').modal('hide');
                showNotification(response.message || 'Jadwal ujian berhasil divalidasi.', 'success', true);
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('Validasi & Jadwalkan');
                handleAjaxError(xhr, 'Terjadi kesalahan saat validasi.');
            }
        });
    });
});
