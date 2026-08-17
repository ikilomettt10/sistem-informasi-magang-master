/**
 * Penilaian: form confirm/edit + export modal filters + rekapitulasi approve
 */
(function () {
    function initPenilaianForm() {
        var meta = document.getElementById('penilaian-script-meta');
        if (!meta) {
            return;
        }

        var canInput = meta.dataset.canInput === '1';

        if (canInput) {
            var form = document.querySelector('form[action*="' + meta.dataset.formSelector + '"]');
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var btnEdit = document.getElementById('btnEdit');
                    var isEdit = btnEdit && btnEdit.classList.contains('btn-secondary');
                    var msg = isEdit
                        ? 'Nilai yang sudah ada akan diperbarui. Lanjutkan?'
                        : meta.dataset.confirmMsg;

                    if (typeof Swal === 'undefined') {
                        if (window.confirm(msg)) {
                            form.submit();
                        }
                        return;
                    }

                    Swal.fire({
                        title: 'Konfirmasi Simpan',
                        text: msg,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#4353ff',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bx bx-save me-1"></i> Simpan',
                        cancelButtonText: 'Batal',
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            }
        }

        var btnEdit = document.getElementById('btnEdit');
        if (!btnEdit) {
            return;
        }

        var isEditMode = false;

        btnEdit.addEventListener('click', function () {
            isEditMode = !isEditMode;
            var inputs = document.querySelectorAll('input[type="number"][name^="nilai"]');

            inputs.forEach(function (input) {
                if (input.value) {
                    if (isEditMode) {
                        input.removeAttribute('disabled');
                        input.removeAttribute('readonly');
                    } else {
                        input.setAttribute('disabled', 'disabled');
                        input.setAttribute('readonly', 'readonly');
                    }
                }
            });

            btnEdit.innerHTML = isEditMode
                ? '<i class="bx bx-x"></i> Batal'
                : '<i class="bx bx-edit"></i> Edit Nilai';
            btnEdit.classList.toggle('btn-warning', !isEditMode);
            btnEdit.classList.toggle('btn-secondary', isEditMode);
        });
    }

    function initExportFilters() {
        if (typeof $ === 'undefined') {
            return;
        }

        var penilaianFilterMeta = document.getElementById('penilaian-filter-meta');
        if (!penilaianFilterMeta) {
            return;
        }

        var urlFilterDosen = penilaianFilterMeta.dataset.urlDosen;
        var urlFilterKelompok = penilaianFilterMeta.dataset.urlKelompok;

        function rebuildOptions($select, data, emptyLabel) {
            var currentVal = $select.val();
            $select.empty().append('<option value="">' + emptyLabel + '</option>');
            $.each(data, function (i, item) {
                $select.append($('<option>', { value: item.id, text: item.nama_dosen || item.nama_kelompok }));
            });
            if ($select.find('option[value="' + currentVal + '"]').length) {
                $select.val(currentVal);
            }
        }

        function setHint($el, text) {
            $el.text(text ? '(' + text + ')' : '');
        }

        $('#exp_prodi_penilaian').on('change', function () {
            var idProdi = $(this).val();

            $('#exp_kelompok_penilaian').empty().append('<option value="">-- Semua Kelompok --</option>');
            setHint($('#label_exp_kelompok_penilaian_hint'), '');

            $.ajax({
                url: urlFilterDosen,
                data: { id_program_studi: idProdi },
                success: function (data) {
                    rebuildOptions($('#exp_dosen_penilaian'), data, '-- Semua Dosen --');
                    setHint($('#label_exp_dosen_penilaian_hint'), idProdi ? 'dari prodi dipilih' : '');
                }
            });
        });

        $('#exp_dosen_penilaian').on('change', function () {
            var idDosen = $(this).val();
            var idProdi = $('#exp_prodi_penilaian').val();

            var hintParts = [];
            if (idProdi) {
                hintParts.push('prodi dipilih');
            }
            if (idDosen) {
                hintParts.push('dosen dipilih');
            }
            setHint($('#label_exp_kelompok_penilaian_hint'), hintParts.length ? 'dari ' + hintParts.join(' & ') : '');

            $.ajax({
                url: urlFilterKelompok,
                data: { id_program_studi: idProdi, id_dosen: idDosen },
                success: function (data) {
                    rebuildOptions($('#exp_kelompok_penilaian'), data, '-- Semua Kelompok --');
                }
            });
        });

        $('#modalExportExcelPenilaian').on('show.bs.modal', function () {
            $('#exp_prodi_penilaian, #exp_dosen_penilaian, #exp_kelompok_penilaian').val('');
            setHint($('#label_exp_dosen_penilaian_hint'), '');
            setHint($('#label_exp_kelompok_penilaian_hint'), '');
        });

        $('#formExportPenilaian').on('submit', function () {
            var $btn = $('#btnDownloadPenilaian');
            setTimeout(function () {
                $btn.prop('disabled', false).html('<i class="mdi mdi-download me-1"></i> Download Excel');
            }, 3000);
        });
    }

    window.confirmApprove = function (formId, roleLabel) {
        if (typeof Swal === 'undefined') {
            if (window.confirm('Setujui rekapitulasi nilai ini sebagai ' + roleLabel + '?')) {
                document.getElementById(formId).submit();
            }
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Persetujuan',
            text: 'Setujui rekapitulasi nilai ini sebagai ' + roleLabel + '? Tindakan ini tidak dapat dibatalkan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bx bx-check me-1"></i> Ya, Setujui',
            cancelButtonText: 'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        initPenilaianForm();
        if (typeof $ !== 'undefined') {
            $(document).ready(initExportFilters);
        } else {
            initExportFilters();
        }
    });
})();
