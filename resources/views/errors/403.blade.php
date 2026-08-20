@extends('errors.layout')

@section('title', 'Akses Ditolak')
@section('code', '403')
@section('heading', 'Akses Ditolak')
@section('message')
    {{ $message ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
@endsection
