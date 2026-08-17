/**
 * Shared DataTables helpers matching data-empty-table attribute pattern.
 * Loaded before page mod_*.js when $mods is set.
 */
(function (window, $) {
    'use strict';

    var DEFAULT_EMPTY = 'Tidak ada data tersedia dalam tabel';

    /**
     * Language options from table's data-empty-table attribute.
     *
     * @param {jQuery|HTMLElement|string} $table
     * @returns {{ language: { emptyTable: string } }}
     */
    function applyEmptyMessage($table) {
        $table = $($table);
        return {
            language: {
                emptyTable: $table.data('empty-table') || DEFAULT_EMPTY,
            },
        };
    }

    /**
     * Init DataTable with empty-table message (no-op if already initialized).
     *
     * @param {jQuery|HTMLElement|string} $table
     * @param {Object} [options] Extra DataTables options
     * @returns {DataTable|null}
     */
    function defaultEmptyDatatable($table, options) {
        if (!$ || !$.fn || !$.fn.DataTable) {
            return null;
        }

        $table = $($table);
        if (!$table.length) {
            return null;
        }

        if ($.fn.DataTable.isDataTable($table)) {
            return $table.DataTable();
        }

        return $table.DataTable($.extend(true, {}, applyEmptyMessage($table), options || {}));
    }

    window.applyEmptyMessage = applyEmptyMessage;
    window.defaultEmptyDatatable = defaultEmptyDatatable;
})(window, window.jQuery);
