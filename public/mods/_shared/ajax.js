/**
 * Shared AJAX helpers (jQuery). Loaded before page mod_*.js when $mods is set.
 */
(function (window, $) {
    'use strict';

    function getCsrfToken() {
        if ($ && $.fn) {
            var fromMeta = $('meta[name="csrf-token"]').attr('content');
            if (fromMeta) {
                return fromMeta;
            }
        }

        var el = document.querySelector('meta[name="csrf-token"]');
        return el ? el.getAttribute('content') : '';
    }

    /**
     * POST with CSRF header (and _token in body when useful).
     *
     * @param {string} url
     * @param {FormData|Object|null} [formDataOrObject]
     * @param {Object} [options] Extra $.ajax options. Use { multipart: true } for FormData uploads.
     * @returns {jqXHR}
     */
    function postForm(url, formDataOrObject, options) {
        options = options || {};
        var token = getCsrfToken();
        var isFormData =
            typeof FormData !== 'undefined' && formDataOrObject instanceof FormData;
        var data = formDataOrObject == null ? {} : formDataOrObject;

        if (isFormData) {
            if (!data.has('_token') && token) {
                data.append('_token', token);
            }
        } else if (typeof data === 'object') {
            if (!Object.prototype.hasOwnProperty.call(data, '_token')) {
                data = $.extend({}, data, { _token: token });
            }
        }

        var ajaxOpts = $.extend({}, options, {
            url: url,
            method: options.method || 'POST',
            data: data,
            headers: $.extend({ 'X-CSRF-TOKEN': token }, options.headers || {}),
        });

        if (isFormData || options.multipart) {
            ajaxOpts.processData = false;
            ajaxOpts.contentType = false;
        }

        delete ajaxOpts.multipart;

        return $.ajax(ajaxOpts);
    }

    window.getCsrfToken = getCsrfToken;
    window.postForm = postForm;
})(window, window.jQuery);
