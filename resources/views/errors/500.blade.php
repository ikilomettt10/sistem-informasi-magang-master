@extends('errors.layout')

@section('title', 'Kesalahan Server')
@section('code', '500')
@section('heading', 'Terjadi Kesalahan')
@section('message')
    {{ $message ?: 'Maaf, terjadi kesalahan pada sistem. Silakan coba lagi nanti atau hubungi administrator.' }}
@endsection
