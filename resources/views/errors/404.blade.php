@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan')
@section('code', '404')
@section('heading', 'Halaman Tidak Ditemukan')
@section('message')
    {{ $message ?: 'Halaman yang Anda cari tidak ditemukan.' }}
@endsection
