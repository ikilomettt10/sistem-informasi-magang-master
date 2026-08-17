/*
Template Name: Qovex - Admin & Dashboard Template
Author: Themesbrand
Website: https://themesbrand.com/
Contact: themesbrand@gmail.com
File: Datatables
*/

$(document).ready(function() {
    $('#datatable').each(function() {
        var $table = $(this);

        if ($.fn.DataTable.isDataTable($table)) {
            return;
        }

        $table.DataTable({
            language: {
                emptyTable: $table.data('empty-table') || 'Tidak ada data tersedia dalam tabel',
            },
        });
    });

    //Buttons examples
    var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });

    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    $("#datatable_length select").addClass('form-select form-select-sm');
});
