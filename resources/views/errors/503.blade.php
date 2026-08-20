@extends('errors.layout')

@section('title', 'Layanan Tidak Tersedia')
@section('code', '503')
@section('heading', 'Layanan Tidak Tersedia')
@section('message')
    {{ $message ?: 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.' }}
@endsection
