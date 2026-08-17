@extends('administrator.layout.main')

@section('content')
    @if (isset($mahasiswa))
        {{-- ROW 1: Profile Mahasiswa --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="page-card-header">
                            <div>
                                <h4 class="card-title mb-1">Profil Mahasiswa</h4>
                                <p class="card-title-desc mb-0">Informasi mahasiswa yang sedang magang.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td style="width: 150px; border-top-width: 0px;"><strong>NIM</strong></td>
                                        <td style="border-top-width: 0px">: {{ $mahasiswa->nim }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama</strong></td>
                                        <td>: {{ $mahasiswa->nama_mhs }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kelas</strong></td>
                                        <td>: {{ $mahasiswa->kelas }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border-bottom-width: 1px"><strong>Program Studi</strong></td>
                                        <td style="border-bottom-width: 1px">: {{ $mahasiswa->programStudi->nama ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td style="width: 150px; border-top-width: 0px;"><strong>Perusahaan</strong></td>
                                        <td style="border-top-width: 0px">: {{ $mahasiswa->kelompokMagang->perusahaan->nama_perusahaan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Dosen Pembimbing</strong></td>
                                        <td>: {{ $mahasiswa->kelompokMagang->dosen->nama_dosen ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border-bottom-width: 1px"><strong>Total Logbook</strong></td>
                                        <td style="border-bottom-width: 1px">:
                                            <span class="badge bg-info">{{ $totalDisetujui }}/{{ $totalLogbooks }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ROW 2: Calendar Logbook --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('administrator.layout.partials.flash-alerts')
                        <div class="page-card-header">
                            <div>
                                <h4 class="card-title mb-1">Kalender Logbook - {{ $mahasiswa->nama_mhs }}</h4>
                                <p class="card-title-desc mb-0">Daftar seluruh kegiatan yang telah dilaksanakan selama magang dalam tampilan kalender.</p>
                            </div>

                            <div class="page-card-header-actions">
                                @include('administrator.logbook.partials.calendar-action-buttons')
                            </div>
                        </div>

                        <div id="calendar"></div>

                        <hr class="my-2 my-md-3">

                        @include('administrator.logbook.partials.calendar-legend')

                        @include('administrator.logbook.partials.modal')
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- MAHASISWA VIEW --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('administrator.layout.partials.flash-alerts')

                        @if (! ($terdaftarPerusahaan ?? false))
                            <div class="page-card-header">
                                <div>
                                    <h4 class="card-title mb-1">Kalender Logbook</h4>
                                    <p class="card-title-desc mb-0">Daftar seluruh kegiatan yang telah dilaksanakan selama magang dalam tampilan kalender.</p>
                                </div>
                            </div>

                            <div class="text-center py-5">
                                <i class="mdi mdi-office-building-outline text-muted" style="font-size: 3rem;"></i>
                                <h5 class="mt-3 mb-2">Belum daftar ke perusahaan</h5>
                                <p class="text-muted mb-4">
                                    Anda belum terdaftar di perusahaan tempat magang.
                                    Silakan daftar terlebih dahulu sebelum mengisi logbook.
                                </p>
                                <a href="{{ route('apps.daftar-perusahaan') }}" class="btn btn-primary">
                                    <i class="mdi mdi-briefcase-outline me-1"></i> Pilih Perusahaan
                                </a>
                            </div>
                        @else
                            <div class="page-card-header">
                                <div>
                                    <h4 class="card-title mb-1">Kalender Logbook</h4>
                                    <p class="card-title-desc mb-0">Daftar seluruh kegiatan yang telah dilaksanakan selama magang dalam tampilan kalender.</p>
                                </div>

                                <div class="page-card-header-actions">
                                    @include('administrator.logbook.partials.calendar-action-buttons')
                                </div>
                            </div>

                            <div id="calendar"></div>

                            <hr class="my-2 my-md-3">

                            @include('administrator.logbook.partials.calendar-legend')

                            @include('administrator.logbook.partials.modal')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('css')
    <style>
        #detail_kegiatan {
            white-space: pre-line;
        }

        .fc-event {
            cursor: pointer;
        }

        .fc-daygrid-event {
            white-space: nowrap;
        }

        .fc-daygrid-event-dot {
            display: none;
        }

        #calendar {
            min-height: 320px;
            margin-top: 0;
        }

        /* Kencangkan jarak judul → toolbar kalender */
        .card-body > .page-card-header + #calendar {
            margin-top: 0;
        }

        @media (max-width: 767.98px) {
            #calendar {
                min-height: 0;
            }

            .card-body > .page-card-header {
                gap: 0.5rem;
                padding-bottom: 0.5rem;
                margin-bottom: 0.5rem;
            }

            #calendar .fc .fc-header-toolbar {
                margin-bottom: 0.4rem !important;
                gap: 0.35rem !important;
            }
        }
    </style>
@endpush
{{-- FullCalendar must load before mods/mod_logbook_calendar.js (see layout base mods stack) --}}
@push('vendor')
    @if (($terdaftarPerusahaan ?? true) || isset($mahasiswa))
        <script src="{{ URL::asset('build/libs/moment/min/moment.min.js') }}"></script>
        <script src="{{ URL::asset('build/libs/fullcalendar/index.global.min.js') }}?v=6.1.15"></script>
    @endif
@endpush
@push('script')
    @if (($terdaftarPerusahaan ?? true) || isset($mahasiswa))
        <script type="application/json" id="logbook-calendar-json">{!! json_encode($logbooks, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
        <div id="logbook-calendar-meta" class="d-none"
            data-role="{{ activeRole() }}"
            data-detail-mode="{{ isset($mahasiswa) ? '1' : '0' }}"
            data-mulai-magang="{{ $mulaiMagang ?? '' }}"
            data-akhir-magang="{{ $akhirMagang ?? '' }}"></div>
        <script>
            (function () {
                var tries = 0;
                var maxTries = 40;

                function fail(message) {
                    var el = document.getElementById('calendar');
                    if (el) {
                        el.innerHTML = '<div class="alert alert-warning mb-0" role="alert">' +
                            message + '</div>';
                    }
                    console.error('[Logbook Calendar]', message);
                }

                function boot() {
                    if (typeof FullCalendar === 'undefined') {
                        tries += 1;
                        if (tries < maxTries) {
                            window.setTimeout(boot, 50);
                            return;
                        }
                        fail('Library FullCalendar tidak termuat. Hard refresh (hapus cache) lalu buka lagi.');
                        return;
                    }

                    if (typeof window.initLogbookCalendar === 'function' || typeof initLogbookCalendar === 'function') {
                        (window.initLogbookCalendar || initLogbookCalendar)();
                        return;
                    }

                    tries += 1;
                    if (tries < maxTries) {
                        window.setTimeout(boot, 50);
                        return;
                    }

                    fail('Script kalender tidak termuat (initLogbookCalendar). Hard refresh atau cek mods/mod_logbook_calendar.js.');
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', boot);
                } else {
                    boot();
                }
            })();
        </script>
    @endif
@endpush
