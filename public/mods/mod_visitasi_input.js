let currentVisitasiId = null;

function openInputVisitasi(visitasiId, isEdit = false) {
    currentVisitasiId = visitasiId;

    const modal = $('#modalInputVisitasi');
    const modalTitle = $('#modalInputVisitasiLabel');
    const submitBtn = $('#btnSubmitVisitasi');

    if (isEdit) {
        // Saat edit: hanya reset preview foto baru dan state tombol
        $('#photoPreview').empty();
        submitBtn.prop('disabled', false).html('<i class="bx bx-save"></i> Update Visitasi');
        modalTitle.text('Edit Visitasi');
    } else {
        // Input baru: reset semua
        resetForm();
        submitBtn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Visitasi');
        modalTitle.text('Input Visitasi');
    }

    // Tampilkan modal SETELAH data dari server berhasil dimuat
    // agar field tanggal dan catatan sudah terisi saat modal muncul
    loadVisitasiData(visitasiId, function() {
        modal.modal('show');
    });
}

function resetForm() {
    $('#formInputVisitasi')[0].reset();
    $('#photoPreview').empty();
    $('#existingPhotos').empty();
    $('#input_tanggal_visitasi').val(new Date().toISOString().split('T')[0]);
}

function loadVisitasiData(visitasiId, callback) {
    $.get(`/apps/visitasi/${visitasiId}/show`, function(data) {
        $('#input_perusahaan_nama').text(data.perusahaan?.nama_perusahaan || '-');

        // Pastikan format tanggal YYYY-MM-DD untuk input type="date"
        const tanggal = data.tanggal_visitasi
            ? data.tanggal_visitasi.toString().substring(0, 10)
            : '';
        $('#input_tanggal_visitasi').val(tanggal);
        $('#input_catatan').val(data.catatan);

        let existingPhotos = [];
        if (data.dokumentasi_visitasi) {
            if (Array.isArray(data.dokumentasi_visitasi)) {
                existingPhotos = data.dokumentasi_visitasi;
            } else {
                try {
                    existingPhotos = JSON.parse(data.dokumentasi_visitasi);
                } catch (e) {
                    existingPhotos = [];
                }
            }
        }
        if (!Array.isArray(existingPhotos)) {
            existingPhotos = [];
        }
        const existingContainer = $('#existingPhotos');
        existingContainer.empty();

        if (existingPhotos.length > 0) {
            existingContainer.html('<div class="fw-bold small mb-2">Foto yang Sudah Ada:</div>');
            const row = $('<div class="d-flex flex-wrap gap-2"></div>');

            existingPhotos.forEach((path, key) => {
                const url = `/storage/${path}`;
                const col = $(`
                    <div class="position-relative" data-key="${key}">
                        <img src="${url}" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #e0e0e0;">
                        <button type="button" class="btn btn-danger btn-sm position-absolute" 
                                style="top: 0; right: 0; padding: 2px 6px; font-size: 10px;"
                                onclick="deleteExistingPhoto(${visitasiId}, ${key})">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                `);
                row.append(col);
            });

            existingContainer.append(row);
        }

        // Panggil callback setelah semua data terisi (misal: buka modal)
        if (typeof callback === 'function') {
            callback();
        }
    }).fail(function() {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal memuat data visitasi.'
        });
    });
}

function deleteExistingPhoto(visitasiId, key) {
    Swal.fire({
        title: 'Hapus Foto?',
        text: 'Foto ini akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3b5de7',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/apps/visitasi/${visitasiId}/delete-image/${key}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $(`[data-key="${key}"]`).fadeOut(300, function() {
                        $(this).remove();
                    });
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.message || 'Gagal menghapus foto.'
                    });
                }
            });
        }
    });
}

$(document).ready(function() {
    $('#input_dokumentasi_visitasi').on('change', function(e) {
        const files = e.target.files;
        const preview = $('#photoPreview');
        preview.empty();

        if (files.length > 5) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Maksimal 5 foto per upload.'
            });
            this.value = '';
            return;
        }

        let totalPhotos = files.length;
        const existingCount = $('#existingPhotos img').length;
        
        if (totalPhotos + existingCount > 5) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: `Total foto maksimal 5. Anda sudah punya ${existingCount} foto.`
            });
            this.value = '';
            return;
        }

        Array.from(files).forEach(file => {
            if (file.size > 2048000) {
                Swal.fire({
                    icon: 'warning',
                    title: 'File Terlalu Besar',
                    text: `${file.name} melebihi 2MB.`
                });
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = $('<img>')
                    .attr('src', e.target.result)
                    .css({
                        width: '80px',
                        height: '60px',
                        objectFit: 'cover',
                        borderRadius: '4px',
                        border: '1px solid #e0e0e0'
                    });
                preview.append(img);
            };
            reader.readAsDataURL(file);
        });
    });

    $('#formInputVisitasi').on('submit', function(e) {
        e.preventDefault();

        const $btn = $('#btnSubmitVisitasi');
        const formData = new FormData(this);

        $.ajax({
            url: `/apps/visitasi/${currentVisitasiId}/update`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message || 'Visitasi berhasil disimpan.',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Visitasi');

                let errorMessage = 'Terjadi kesalahan saat menyimpan.';

                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    errorMessage = errors.join('\n');
                } else if (xhr.responseJSON?.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: errorMessage
                });
            }
        });
    });

    $('#modalInputVisitasi').on('hidden.bs.modal', function() {
        resetForm();
    });
});
