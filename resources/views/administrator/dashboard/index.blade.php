@extends('administrator.layout.main')

@section('content')
    @if (session('switchRoles') == 'Super_Admin')
        @include('administrator.dashboard.partials.super-admin')
    @elseif (session('switchRoles') == 'Koordinator_Magang')
        @include('administrator.dashboard.partials.koordinatormagang')
    @elseif (session('switchRoles') == 'Mahasiswa')
        @include('administrator.dashboard.partials.mahasiswa')
    @elseif (session('switchRoles') == 'Dosen_Pembimbing')
        @include('administrator.dashboard.partials.dosen')
    @elseif (session('switchRoles') == 'Pembimbing_Lapang')
        @include('administrator.dashboard.partials.pembimbinglapang')
    @elseif (session('switchRoles') == 'Koordinator_Prodi')
        @include('administrator.dashboard.partials.koordinatorprodi')
    @elseif (session('switchRoles') == 'Koordinator_Jurusan')
        @include('administrator.dashboard.partials.koordinatorjurusan')
    @elseif (session('switchRoles') == 'Admin_prodi')
        @include('administrator.dashboard.partials.adminprodi')
    @endif
@endsection

{{-- ApexCharts + chart payload harus di @stack('vendor') sebelum mod_dashboard_charts.js --}}
@if (($mods ?? null) === 'dashboard_charts' || in_array(session('switchRoles'), ['Dosen_Pembimbing', 'Pembimbing_Lapang']))
    @push('vendor')
        @include('administrator.layout.partials.assets.apexcharts')
        @if (!empty($chartData))
            <script type="application/json" id="dashboard-chart-data">{!! json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
            <script>
                (function () {
                    var el = document.getElementById('dashboard-chart-data');
                    if (!el) {
                        window.DASHBOARD_CHART_DATA = {};
                        return;
                    }
                    try {
                        window.DASHBOARD_CHART_DATA = JSON.parse(el.textContent || '{}');
                    } catch (e) {
                        window.DASHBOARD_CHART_DATA = {};
                    }
                })();
            </script>
        @endif
    @endpush
@endif
