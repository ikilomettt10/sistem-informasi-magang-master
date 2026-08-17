@extends('administrator.layout.base')

@section('app')
    <div class="container-fluid">
        <div id="layout-wrapper">

            @include('administrator.layout.partials.top-nav')

            @include('administrator.layout.partials.side-nav')

            @yield('main')

        </div>
    </div>
@endsection
