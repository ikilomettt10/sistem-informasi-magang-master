<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <link rel="shortcut icon" href="{{ asset('storage/images/settings/' . (getSetting('app_favicon') ?: 'poliwangi.png')) }}">
    <title>{{ $title ?? 'Administrator' }} | Administrator {{ getSetting('app_name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="Sistem Informasi Monitoring Magang" name="description" />

    <link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ URL::asset('build/css/pace-theme-minimal.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ URL::asset('build/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/dokumen-responsive.css') }}?v={{ @filemtime(public_path('css/dokumen-responsive.css')) ?: '1' }}" rel="stylesheet" type="text/css" />

    <div id="app-url-meta" class="d-none"
        data-base-url="{{ url('/') }}"
        data-asset-url="{{ asset('/') }}"></div>
    <script>
        var BASE_URL = document.getElementById('app-url-meta').dataset.baseUrl;
        var ASSET_URL = document.getElementById('app-url-meta').dataset.assetUrl;
    </script>

    <style>
        .table-striped > thead > tr > th,
        table.dataTable.table-striped thead > tr > th {
            background-color: #3b5de7 !important;
            color: #ffffff !important;
            border-top: none !important;
            border-bottom: none !important;
            border-left: 1px solid rgba(255, 255, 255, 0.3) !important;
            border-right: none !important;
            vertical-align: middle;
        }

        .table-striped > thead > tr > th:first-child,
        table.dataTable.table-striped thead > tr > th:first-child {
            border-left: none !important;
        }

        .table-striped > tbody > tr > td,
        table.dataTable.table-striped tbody > tr > td {
            border-top: none !important;
            border-bottom: 1px solid #e0e0e0 !important;
            border-left: 1px solid #e0e0e0 !important;
            border-right: none !important;
            vertical-align: middle;
        }

        .table-striped > tbody > tr > td:first-child,
        table.dataTable.table-striped tbody > tr > td:first-child {
            border-left: none !important;
        }

        table.dataTable.table-striped {
            border-collapse: collapse !important;
        }

        .table-striped tbody .text-muted,
        table.dataTable.table-striped tbody .text-muted {
            color: #8687a7 !important;
        }

        .modal-header .modal-title,
        .modal-body .form-label {
            color: #252f40 !important;
            font-weight: 600;
        }

        .modal-body .form-control,
        .modal-body select.form-control {
            color: #67748e !important;
        }

        .modal-body .form-control::placeholder {
            color: #adb5bd;
            opacity: 1;
        }

        .modal-body label .text-danger,
        .modal-body .text-danger {
            color: #f44335 !important;
        }

        .modal-footer .btn {
            color: #ffffff;
        }

    </style>

    @stack('css')
</head>

<body data-layout="detached" data-topbar="colored">

    @yield('app')

    <script src="{{ URL::asset('build/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/pace.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/node-waves/waves.min.js') }}"></script>

    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    {{-- Vendor opsional (DataTables/TinyMCE/ApexCharts): harus sebelum mod_*.js --}}
    @stack('vendor')

    @if (isset($mods))
        {{-- Shared helpers (ajax / swal / datatable) before page mods --}}
        <script src="{{ asset('mods/_shared/ajax.js') }}?v={{ @filemtime(public_path('mods/_shared/ajax.js')) ?: '1' }}"></script>
        <script src="{{ asset('mods/_shared/swal.js') }}?v={{ @filemtime(public_path('mods/_shared/swal.js')) ?: '1' }}"></script>
        <script src="{{ asset('mods/_shared/datatable.js') }}?v={{ @filemtime(public_path('mods/_shared/datatable.js')) ?: '1' }}"></script>
        <script src="{{ asset('mods/_shared/activity-journal.js') }}?v={{ @filemtime(public_path('mods/_shared/activity-journal.js')) ?: '1' }}"></script>
        @if (is_array($mods))
            @foreach ($mods as $mod)
                <script src="{{ asset('mods/mod_' . $mod . '.js') }}?v={{ @filemtime(public_path('mods/mod_' . $mod . '.js')) ?: '1' }}"></script>
            @endforeach
        @else
            <script src="{{ asset('mods/mod_' . $mods . '.js') }}?v={{ @filemtime(public_path('mods/mod_' . $mods . '.js')) ?: '1' }}"></script>
        @endif
    @endif

    {{-- Global flash helper (data via #swal-flash-data / data-auto-show-modal) --}}
    <script src="{{ asset('mods/mod_swal_flash.js') }}"></script>

    @stack('script')
    @yield('js')
</body>

</html>
