/**
 * Global SweetAlert flash + auto-show helpers.
 * Expects optional DOM nodes:
 * - #swal-flash-data (application/json): { icon, title, text, confirmButtonText? }
 * - #undangan-bergabung-alert[data-message]
 * - [data-auto-show-modal="#modalId"]
 */
(function () {
    function parseJsonScript(el) {
        if (!el) {
            return null;
        }
        try {
            return JSON.parse(el.textContent);
        } catch (e) {
            return null;
        }
    }

    function showFlashFromElement() {
        if (typeof Swal === 'undefined') {
            return;
        }

        var payload = parseJsonScript(document.getElementById('swal-flash-data'));
        if (payload && payload.text) {
            Swal.fire({
                icon: payload.icon || 'info',
                title: payload.title || '',
                text: payload.text,
                confirmButtonText: payload.confirmButtonText || 'OK',
            });
            return;
        }

        var undangan = document.getElementById('undangan-bergabung-alert');
        if (undangan && undangan.dataset.message) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: undangan.dataset.message,
                confirmButtonText: 'OK',
            });
        }
    }

    function autoShowModals() {
        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            return;
        }

        document.querySelectorAll('[data-auto-show-modal]').forEach(function (trigger) {
            var selector = trigger.getAttribute('data-auto-show-modal');
            if (!selector) {
                return;
            }
            var modalEl = document.querySelector(selector);
            if (modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        showFlashFromElement();
        autoShowModals();
    });
})();
