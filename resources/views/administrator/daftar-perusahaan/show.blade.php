@extends('administrator.layout.main')

@section('content')
    @include('administrator.daftar-perusahaan.partials.detail')
@endsection

@push('css')
    <style>
        .swal2-popup.swal2-daftar-perusahaan {
            padding: 1.75rem 1.5rem 1.5rem;
            background-image: none !important;
        }

        .swal2-popup.swal2-daftar-perusahaan .swal2-icon {
            margin: 0.25rem auto 0.75rem;
            width: 3.5rem;
            height: 3.5rem;
        }

        .swal2-popup.swal2-daftar-perusahaan .swal2-icon .swal2-icon-content {
            font-size: 2rem;
        }

        .swal2-popup.swal2-daftar-perusahaan .swal2-title {
            margin-bottom: 0.75rem;
            padding: 0;
        }

        .swal2-popup.swal2-daftar-perusahaan .swal2-html-container {
            margin: 0;
            padding: 0;
            text-align: left;
        }

        .swal2-popup.swal2-daftar-perusahaan .swal2-actions {
            margin-top: 1.25rem;
        }
    </style>
@endpush
