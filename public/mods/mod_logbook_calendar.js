/**
 * Logbook Calendar Module
 * Handles FullCalendar initialization and interactions for logbook display
 *
 * Dependencies:
 * - FullCalendar 6.x (loaded in index.blade.php)
 * - Moment.js (loaded in index.blade.php)
 * - jQuery (loaded in base.blade.php)
 * - mod_logbook.js (must load first for lihatData, tambahData functions)
 *
 * Global variables expected from index.blade.php:
 * - window.logbookCalendarData (array): Logbook objects with id, tanggal, kegiatan, status_validasi
 * - window.currentUserRole (string): Active user role (Mahasiswa, Dosen_Pembimbing, etc)
 * - window.isDetailMode (boolean): True if viewing specific mahasiswa logbook
 */

var STORAGE_KEY = 'logbook_calendar_date';
var COLOR_APPROVED = '#28a745';
var COLOR_PENDING = '#ffc107';
var MOBILE_BREAKPOINT = 768;

function isMobileCalendar() {
    return window.innerWidth <= MOBILE_BREAKPOINT;
}

function getInitialView() {
    // Always show month grid (true calendar). "Daftar" remains optional via toolbar.
    return 'dayGridMonth';
}

function getHeaderToolbar() {
    if (isMobileCalendar()) {
        return {
            left: 'prev,next',
            center: 'title',
            right: 'dayGridMonth,listMonth'
        };
    }

    return {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,listMonth'
    };
}

function canAddLogbook() {
    var allowedRoles = ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin'];

    if (!allowedRoles.includes(window.currentUserRole)) {
        return false;
    }

    if (window.isDetailMode &&
        !['Koordinator_Magang', 'Super_Admin'].includes(window.currentUserRole)) {
        return false;
    }

    return true;
}

function transformLogbooksToEvents(logbooks) {
    if (!logbooks || !Array.isArray(logbooks)) {
        return [];
    }

    var maxTitle = isMobileCalendar() ? 28 : 40;

    return logbooks.map(function (logbook) {
        var isApproved = logbook.status_validasi &&
            logbook.status_validasi.toLowerCase() === 'disetujui';

        var title = logbook.kegiatan || 'Logbook';
        if (title.length > maxTitle) {
            title = title.substring(0, maxTitle) + '...';
        }

        return {
            id: logbook.id,
            title: title,
            start: logbook.tanggal,
            allDay: true,
            backgroundColor: isApproved ? COLOR_APPROVED : COLOR_PENDING,
            borderColor: isApproved ? COLOR_APPROVED : COLOR_PENDING,
            textColor: '#ffffff',
            extendedProps: {
                logbookId: logbook.id,
                status: logbook.status_validasi,
                kegiatan: logbook.kegiatan,
                mahasiswaId: logbook.id_mahasiswa
            }
        };
    });
}

function handleLogbookEventClick(info) {
    info.jsEvent.preventDefault();

    // Tutup popover FullCalendar jika sedang terbuka sebelum modal muncul
    var popover = document.querySelector('.fc-popover');
    if (popover) {
        popover.style.display = 'none';
    }

    var logbookId = info.event.extendedProps.logbookId;
    var showUrl = BASE_URL + '/apps/logbook/' + logbookId + '/show';

    if (typeof lihatData === 'function') {
        lihatData(logbookId, showUrl);
    } else {
        console.error('lihatData function not found in mod_logbook.js');
    }
}

function handleCalendarDateClick(info) {
    // Jika tanggal sudah ada logbook → tidak ada aksi (user bisa klik event atau +N more)
    var existingOnDate = (window.logbookCalendarData || []).filter(function (lb) {
        return lb.tanggal === info.dateStr;
    });

    if (existingOnDate.length > 0) {
        return;
    }

    // Tanggal kosong → buka modal tambah (hanya untuk role yang boleh)
    if (!canAddLogbook()) {
        return;
    }

    if (typeof tambahData === 'function') {
        tambahData();

        setTimeout(function () {
            var dateInput = document.getElementById('tanggal');
            if (dateInput) {
                dateInput.value = info.dateStr;
            }
        }, 100);
    } else {
        console.error('tambahData function not found in mod_logbook.js');
    }
}

function parseYmd(value) {
    if (!value || typeof value !== 'string') {
        return null;
    }

    var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value.trim());
    if (!match) {
        return null;
    }

    var d = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
    return isNaN(d.getTime()) ? null : d;
}

function formatYmd(date) {
    var y = date.getFullYear();
    var m = String(date.getMonth() + 1).padStart(2, '0');
    var d = String(date.getDate()).padStart(2, '0');
    return y + '-' + m + '-' + d;
}

function addDaysYmd(ymd, days) {
    var date = parseYmd(ymd);
    if (!date) {
        return ymd;
    }
    date.setDate(date.getDate() + days);
    return formatYmd(date);
}

/**
 * FullCalendar blank-calendar bug: initialDate outside validRange renders empty grid.
 * Prefer today (if in range), else stored month, else mulaiMagang, else start of range.
 */
function resolveInitialDate(mulaiMagang, akhirMagangExclusive) {
    var start = parseYmd(mulaiMagang);
    var endExclusive = parseYmd(akhirMagangExclusive);
    var candidates = [];

    var today = new Date();
    today.setHours(0, 0, 0, 0);
    candidates.push(today);

    var stored = parseYmd(getStoredDate());
    if (stored) {
        candidates.push(stored);
    }

    if (start) {
        candidates.push(start);
    }

    for (var i = 0; i < candidates.length; i++) {
        var candidate = candidates[i];
        if (start && candidate < start) {
            continue;
        }
        if (endExclusive && candidate >= endExclusive) {
            continue;
        }
        return formatYmd(candidate);
    }

    if (start) {
        return formatYmd(start);
    }

    return undefined;
}

function syncCalendarLayout(calendar) {
    if (!calendar) {
        return;
    }

    calendar.setOption('headerToolbar', getHeaderToolbar());
    calendar.setOption('height', isMobileCalendar() ? 'auto' : 650);
    calendar.setOption('dayMaxEvents', isMobileCalendar() ? 2 : true);

    // Keep month grid on breakpoint change unless user already chose list view.
    var current = calendar.view && calendar.view.type;
    if (current !== 'listMonth' && current !== 'dayGridMonth') {
        calendar.changeView(getInitialView());
    } else if (current === 'listMonth' && !isMobileCalendar()) {
        // Returning to desktop: prefer calendar grid.
        calendar.changeView('dayGridMonth');
    }

    try {
        calendar.updateSize();
    } catch (e) {}
}

function handleCalendarResize(calendar) {
    var currentWidth = window.innerWidth;

    window.addEventListener('resize', function () {
        var newWidth = window.innerWidth;
        var crossed =
            (currentWidth > MOBILE_BREAKPOINT && newWidth <= MOBILE_BREAKPOINT) ||
            (currentWidth <= MOBILE_BREAKPOINT && newWidth > MOBILE_BREAKPOINT);

        if (crossed) {
            syncCalendarLayout(calendar);
            currentWidth = newWidth;
        }
    });
}

function getCalendarConfig(events, options) {
    options = options || {};
    var allowValidRange = options.allowValidRange !== false;

    var meta = document.getElementById('logbook-calendar-meta');
    var mulaiMagang = meta ? (meta.dataset.mulaiMagang || '') : '';
    var akhirMagang = meta ? (meta.dataset.akhirMagang || '') : '';
    var akhirMagangExclusive = akhirMagang ? addDaysYmd(akhirMagang, 1) : '';
    var initialDate = resolveInitialDate(mulaiMagang, akhirMagangExclusive);

    var config = {
        // Avoid missing locale packs breaking render on some builds.
        initialView: getInitialView(),
        headerToolbar: getHeaderToolbar(),
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            list: 'Daftar'
        },
        events: events,
        editable: false,
        selectable: true,
        selectMirror: false,
        dayMaxEvents: isMobileCalendar() ? 2 : true,
        height: isMobileCalendar() ? 'auto' : 650,
        stickyHeaderDates: false,
        datesSet: function (info) {
            storeDate(info.view.currentStart);
        },
        eventClick: handleLogbookEventClick,
        dateClick: handleCalendarDateClick,
        moreLinkContent: function (args) {
            return { html: '<span class="fc-more-link-custom">+' + args.num + ' more</span>' };
        },
        moreLinkDidMount: function (args) {
            // Warna "+N more" mengikuti status logbook di hari tersebut
            var el = args.el;
            var cell = el.closest('[data-date]');
            var dateStr = cell ? cell.getAttribute('data-date') : '';

            var eventsOnDay = dateStr
                ? (window.logbookCalendarData || []).filter(function (lb) {
                    return lb.tanggal === dateStr;
                })
                : [];
            var allApproved = eventsOnDay.length > 0 && eventsOnDay.every(function (lb) {
                return lb.status_validasi && lb.status_validasi.toLowerCase() === 'disetujui';
            });
            var color = allApproved ? COLOR_APPROVED : COLOR_PENDING;
            var span = el.querySelector('.fc-more-link-custom');
            if (span) {
                span.style.color = color;
                span.style.fontWeight = '600';
            }
        },
        eventDidMount: function (info) {
            if (info.event.extendedProps.kegiatan) {
                info.el.title = info.event.extendedProps.kegiatan;
            }
        }
    };

    if (initialDate) {
        config.initialDate = initialDate;
    }

    // Only constrain navigation when range is valid AND initialDate is inside it.
    // FullCalendar can render a completely blank canvas when initialDate is outside validRange.
    var start = parseYmd(mulaiMagang);
    var endExclusive = parseYmd(akhirMagangExclusive);
    var initial = parseYmd(initialDate);
    var initialInRange =
        !start ||
        !endExclusive ||
        (initial && initial >= start && initial < endExclusive) ||
        (start && start < endExclusive && !initial);

    if (
        allowValidRange &&
        start &&
        endExclusive &&
        start < endExclusive &&
        initialInRange
    ) {
        config.validRange = {
            start: mulaiMagang,
            end: akhirMagangExclusive
        };
    }

    return config;
}

function calendarHasVisibleView(calendarEl) {
    if (!calendarEl) {
        return false;
    }

    var viewNode = calendarEl.querySelector(
        '.fc-scrollgrid, .fc-daygrid-body, .fc-list-table, .fc-view-harness .fc-view'
    );
    if (!viewNode) {
        return false;
    }

    var harness = calendarEl.querySelector('.fc-view-harness') || viewNode;
    return harness.getBoundingClientRect().height >= 8;
}

function getStoredDate() {
    try {
        var stored = sessionStorage.getItem(STORAGE_KEY);
        if (stored) {
            // Accept YYYY-MM or YYYY-MM-DD from storage
            if (/^\d{4}-\d{2}$/.test(stored)) {
                return stored + '-01';
            }
            return stored;
        }
    } catch (e) {}
    return undefined;
}

function storeDate(date) {
    try {
        var d = new Date(date);
        var year = d.getFullYear();
        var month = String(d.getMonth() + 1).padStart(2, '0');
        sessionStorage.setItem(STORAGE_KEY, year + '-' + month);
    } catch (e) {}
}

function initLogbookCalendar() {
    var calendarEl = document.getElementById('calendar');

    if (!calendarEl) {
        console.warn('[Logbook Calendar] Calendar element #calendar not found');
        return;
    }

    if (calendarEl.dataset.fcReady === '1') {
        return;
    }

    function showCalendarError(message) {
        calendarEl.innerHTML =
            '<div class="alert alert-warning mb-0" role="alert">' +
            '<strong>Kalender gagal dimuat.</strong> ' + message +
            '</div>';
        calendarEl.dataset.fcReady = '0';
        console.error('[Logbook Calendar]', message);
    }

    var meta = document.getElementById('logbook-calendar-meta');
    var jsonEl = document.getElementById('logbook-calendar-json');

    if (meta) {
        window.currentUserRole = meta.dataset.role || window.currentUserRole;
        window.isDetailMode = meta.dataset.detailMode === '1';
    }

    if (jsonEl) {
        try {
            window.logbookCalendarData = JSON.parse(jsonEl.textContent || '[]');
        } catch (e) {
            window.logbookCalendarData = [];
            console.warn('[Logbook Calendar] Failed to parse calendar JSON', e);
        }
    }

    if (!window.logbookCalendarData) {
        window.logbookCalendarData = [];
    }

    if (!Array.isArray(window.logbookCalendarData)) {
        window.logbookCalendarData = [];
    }

    if (typeof FullCalendar === 'undefined') {
        showCalendarError('Library FullCalendar tidak termuat. Coba hard refresh (hapus cache) lalu buka lagi.');
        return;
    }

    try {
        // Clear any stale session date that may force blank month.
        try {
            sessionStorage.removeItem(STORAGE_KEY);
        } catch (e) {}

        var events = transformLogbooksToEvents(window.logbookCalendarData);

        function mountCalendar(allowValidRange) {
            var config = getCalendarConfig(events, { allowValidRange: allowValidRange });
            var calendar = new FullCalendar.Calendar(calendarEl, config);
            calendar.render();

            try {
                calendar.updateSize();
            } catch (e) {}

            handleCalendarResize(calendar);
            window.logbookCalendarInstance = calendar;

            return { calendar: calendar, config: config };
        }

        var mounted = mountCalendar(true);

        function finalizeOrRetry(attempt) {
            try {
                if (window.logbookCalendarInstance) {
                    window.logbookCalendarInstance.updateSize();
                }
            } catch (e) {}

            if (calendarHasVisibleView(calendarEl)) {
                calendarEl.dataset.fcReady = '1';
                console.log('[Logbook Calendar] Initialized successfully with ' + events.length + ' events', {
                    awal: (meta && meta.dataset.mulaiMagang) || null,
                    akhir: (meta && meta.dataset.akhirMagang) || null,
                    initialDate: mounted.config.initialDate || null,
                    validRange: mounted.config.validRange || null,
                    view: window.logbookCalendarInstance &&
                        window.logbookCalendarInstance.view &&
                        window.logbookCalendarInstance.view.type
                });
                return;
            }

            if (attempt < 1) {
                try {
                    if (window.logbookCalendarInstance) {
                        window.logbookCalendarInstance.destroy();
                    }
                } catch (e) {}
                calendarEl.innerHTML = '';
                mounted = mountCalendar(false);
                window.setTimeout(function () {
                    finalizeOrRetry(attempt + 1);
                }, 60);
                return;
            }

            showCalendarError(
                'Tampilan kosong setelah inisialisasi. Refresh halaman, atau cek tanggal mulai/akhir magang di data kelompok.'
            );
        }

        window.setTimeout(function () {
            finalizeOrRetry(0);
        }, 0);

        window.addEventListener(
            'load',
            function () {
                try {
                    if (window.logbookCalendarInstance) {
                        window.logbookCalendarInstance.updateSize();
                    }
                } catch (e) {}
            },
            { once: true }
        );
    } catch (error) {
        showCalendarError(error && error.message ? error.message : String(error));
    }
}

window.initLogbookCalendar = initLogbookCalendar;
