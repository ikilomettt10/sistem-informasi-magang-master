@extends('administrator.layout.app')

@section('main')
    <div class="main-content">
        <div class="page-content">
            <div class="row mb-5 mb-lg-0">
                <div class="col-12">
                    <div class="page-title-box d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2">
                        <h4 class="page-title mb-0 font-size-18">{{ $title }}</h4>

                        @if (isset($breadcrumbs))
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0 flex-wrap">
                                    @foreach ($breadcrumbs as $item)
                                        @if (isset($item['is_active']) && $item['is_active'])
                                            <li class="breadcrumb-item active">{{ $item['title'] }}</li>
                                        @else
                                            <li class="breadcrumb-item">
                                                <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ol>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @yield('content')

            @include('administrator.layout.partials.swal-flash-data')
        </div>

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        {{ getSetting('app_copyright') }}
                    </div>
                </div>
            </div>
        </footer>
    </div>
@endsection
