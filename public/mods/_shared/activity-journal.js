/**
 * Shared approve-all / publish / unpublish confirms for Logbook & Pembimbingan.
 * Loaded with other mods/_shared scripts before page mod_*.js.
 */
(function (window, $) {
    'use strict';

    function csrfToken() {
        if (typeof window.getCsrfToken === 'function') {
            return window.getCsrfToken();
        }
        var el = document.querySelector('meta[name="csrf-token"]');
        return el ? el.getAttribute('content') : '';
    }

    function notifySuccess(message) {
        if (typeof Swal === 'undefined') {
            window.alert(message);
            location.reload();
            return;
        }

        Swal.fire({
            title: 'Berhasil!',
            text: message,
            icon: 'success',
            confirmButtonText: 'OK',
        }).then(function () {
            location.reload();
        });
    }

    function notifyError(xhr, fallback) {
        var message = fallback || 'Terjadi kesalahan.';
        if (xhr && xhr.responseJSON) {
            if (xhr.status === 422 && xhr.responseJSON.errors) {
                var errors = xhr.responseJSON.errors;
                message = Object.keys(errors).map(function (key) {
                    return errors[key][0];
                }).join('\n');
            } else if (xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
        }

        if (typeof Swal === 'undefined') {
            window.alert(message);
            return;
        }

        Swal.fire('Error', message, 'error');
    }

    /**
     * @param {{
     *   title: string,
     *   message: string,
     *   icon?: string,
     *   confirmText?: string,
     *   confirmColor?: string,
     *   url: string,
     *   successFallback: string,
     *   errorFallback: string
     * }} opts
     */
    function confirmThenPost(opts) {
        var fire = typeof Swal !== 'undefined'
            ? Swal.fire({
                title: opts.title,
                html: opts.message,
                icon: opts.icon || 'question',
                showCancelButton: true,
                confirmButtonColor: opts.confirmColor || '#3085d6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: opts.confirmText || 'Ya',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            })
            : Promise.resolve({
                isConfirmed: window.confirm(opts.title + '\n' + (opts.message || '').replace(/<[^>]+>/g, '')),
            });

        fire.then(function (result) {
            if (!result || !result.isConfirmed) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: opts.url,
                data: { _token: csrfToken() },
                success: function (response) {
                    notifySuccess((response && response.message) || opts.successFallback);
                },
                error: function (xhr) {
                    notifyError(xhr, opts.errorFallback);
                },
            });
        });
    }

    function capitalize(label) {
        if (!label) {
            return '';
        }
        return label.charAt(0).toUpperCase() + label.slice(1);
    }

    /**
     * @param {string} label e.g. "logbook" | "pembimbingan"
     * @param {string} mahasiswaName
     * @param {string} formAction
     */
    function approveAll(label, mahasiswaName, formAction) {
        var titleLabel = capitalize(label);
        confirmThenPost({
            title: 'Setujui Semua ' + titleLabel + '?',
            message:
                'Apakah Anda yakin ingin menyetujui <strong>semua ' +
                label +
                '</strong> dari:<br><strong>' +
                mahasiswaName +
                '</strong>?<br><br><small class="text-muted">Mahasiswa tidak akan bisa mengubah ' +
                label +
                ' yang sudah disetujui.</small>',
            icon: 'question',
            confirmText: 'Ya, Setujui Semua!',
            confirmColor: '#28a745',
            url: formAction,
            successFallback: 'Semua ' + label + ' berhasil disetujui!',
            errorFallback: 'Terjadi kesalahan saat menyetujui ' + label + '.',
        });
    }

    /**
     * @param {string} label
     * @param {string} mahasiswaName
     * @param {string} formAction
     * @param {string} publishHint small muted hint under the confirm message
     */
    function publish(label, mahasiswaName, formAction, publishHint) {
        var titleLabel = capitalize(label);
        confirmThenPost({
            title: 'Publish ' + titleLabel + '?',
            message:
                'Apakah Anda yakin ingin mempublikasikan ' +
                label +
                ' dari:<br><strong>' +
                mahasiswaName +
                '</strong>?<br><br><small class="text-muted">' +
                (publishHint || '') +
                '</small>',
            icon: 'question',
            confirmText: 'Ya, Publish!',
            confirmColor: '#f0ad4e',
            url: formAction,
            successFallback: titleLabel + ' berhasil dipublikasikan!',
            errorFallback: 'Terjadi kesalahan saat mempublikasikan ' + label + '.',
        });
    }

    /**
     * @param {string} label
     * @param {string} mahasiswaName
     * @param {string} formAction
     * @param {string} unpublishHint
     */
    function unpublish(label, mahasiswaName, formAction, unpublishHint) {
        var titleLabel = capitalize(label);
        confirmThenPost({
            title: 'Batalkan Publish ' + titleLabel + '?',
            message:
                'Apakah Anda yakin ingin membatalkan publikasi ' +
                label +
                ' dari:<br><strong>' +
                mahasiswaName +
                '</strong>?<br><br><small class="text-muted">' +
                (unpublishHint || '') +
                '</small>',
            icon: 'warning',
            confirmText: 'Ya, Batalkan!',
            confirmColor: '#6c757d',
            url: formAction,
            successFallback: 'Publikasi ' + label + ' berhasil dibatalkan.',
            errorFallback: 'Terjadi kesalahan saat membatalkan publikasi ' + label + '.',
        });
    }

    window.ActivityJournal = {
        confirmThenPost: confirmThenPost,
        approveAll: approveAll,
        publish: publish,
        unpublish: unpublish,
    };
})(window, window.jQuery);
