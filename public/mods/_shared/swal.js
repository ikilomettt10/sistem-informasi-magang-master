/**
 * Shared SweetAlert2 helpers. Loaded before page mod_*.js when $mods is set.
 */
(function (window) {
    'use strict';

    /**
     * Confirm dialog. Resolves true when confirmed, false otherwise.
     *
     * @param {{ title?: string, text?: string, confirmText?: string, cancelText?: string, icon?: string, confirmButtonColor?: string, cancelButtonColor?: string }} opts
     * @returns {Promise<boolean>}
     */
    function confirmAction(opts) {
        opts = opts || {};

        if (typeof Swal === 'undefined') {
            return Promise.resolve(
                window.confirm((opts.title || 'Konfirmasi') + (opts.text ? '\n' + opts.text : ''))
            );
        }

        return Swal.fire({
            title: opts.title || 'Konfirmasi',
            text: opts.text || '',
            icon: opts.icon || 'warning',
            showCancelButton: true,
            confirmButtonColor: opts.confirmButtonColor || '#3085d6',
            cancelButtonColor: opts.cancelButtonColor || '#d33',
            confirmButtonText: opts.confirmText || 'Ya',
            cancelButtonText: opts.cancelText || 'Batal',
        }).then(function (result) {
            return !!(result && result.isConfirmed);
        });
    }

    function toastSuccess(message, title) {
        if (typeof Swal === 'undefined') {
            window.alert(message || 'Berhasil');
            return Promise.resolve();
        }

        return Swal.fire({
            icon: 'success',
            title: title || 'Berhasil',
            text: message || '',
            timer: 1500,
            showConfirmButton: false,
        });
    }

    function toastError(message, title) {
        if (typeof Swal === 'undefined') {
            window.alert(message || 'Terjadi kesalahan');
            return Promise.resolve();
        }

        return Swal.fire({
            icon: 'error',
            title: title || 'Gagal',
            text: message || 'Terjadi kesalahan',
        });
    }

    window.confirmAction = confirmAction;
    window.toastSuccess = toastSuccess;
    window.toastError = toastError;
})(window);
