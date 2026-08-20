@extends('errors.layout')

@section('title', 'Sesi Berakhir')
@section('code', '419')
@section('heading', 'Sesi Berakhir')
@section('message')
    {{ $message ?: 'Sesi Anda telah berakhir. Silakan muat ulang halaman lalu coba lagi.' }}
@endsection
