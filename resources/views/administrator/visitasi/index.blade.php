@extends('administrator.layout.main')

@push('css')
    <link href="{{ URL::asset('build/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush

@push('script')
    <script src="{{ URL::asset('build/libs/select2/js/select2.min.js') }}"></script>
@endpush

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if ($role === 'Koordinator_Magang' || $role === 'Super_Admin')
                        @include('administrator.visitasi.partials.table_dosen')
                    @elseif (in_array($role, ['Koordinator_Jurusan', 'Koordinator_Prodi']))
                        @include('administrator.visitasi.partials.table_dosen')
                    @else
                        @include('administrator.visitasi.partials.table_perusahaan')
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($role === 'Koordinator_Magang' || $role === 'Super_Admin')
        @include('administrator.visitasi.partials.modal_tugaskan')
    @endif
@endsection
