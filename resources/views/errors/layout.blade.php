<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Error') | {{ config('app.name', 'Sistem Informasi MKI') }}</title>
    <link href="{{ asset('build/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('build/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        body { background: #f5f6f8; }
        .error-card { border: 0; border-radius: 16px; box-shadow: 0 8px 30px rgba(15, 23, 42, .08); }
        .error-code { font-size: 4rem; font-weight: 700; color: #3b5de7; line-height: 1; }
        .error-actions a { min-width: 140px; }
    </style>
</head>
<body>
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden error-card">
                        <div class="card-body">
                            <div class="text-center p-3">
                                @php
                                    $logo = null;
                                    try {
                                        $logoName = function_exists('getSetting') ? getSetting('app_logo') : null;
                                        if ($logoName) {
                                            $logo = asset('storage/images/settings/' . $logoName);
                                        }
                                    } catch (\Throwable $e) {
                                        $logo = null;
                                    }
                                @endphp

                                @if ($logo)
                                    <img src="{{ $logo }}" alt="Logo" height="56" class="mb-3"
                                        onerror="this.style.display='none'">
                                @endif

                                <div class="error-code mt-2">@yield('code')</div>
                                <h4 class="mb-3 mt-3">@yield('heading')</h4>
                                <p class="mb-4 text-muted mx-auto" style="max-width: 28rem;">
                                    @hasSection('message')
                                        @yield('message')
                                    @else
                                        {{ $message ?? 'Terjadi masalah saat memproses permintaan Anda.' }}
                                    @endif
                                </p>

                                <div class="error-actions d-flex flex-wrap gap-2 justify-content-center">
                                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}"
                                        class="btn btn-outline-primary waves-effect">
                                        Kembali
                                    </a>
                                    <a href="{{ url('/') }}" class="btn btn-primary waves-effect waves-light">
                                        Ke Beranda
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4 text-muted">
                        <small>{{ config('app.name', 'Sistem Informasi MKI') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
