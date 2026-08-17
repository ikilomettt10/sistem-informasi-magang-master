@extends('administrator.layout.base')

@section('app')
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden">
                        <div class="bg-login text-center">
                            <div class="bg-login-overlay"></div>
                            <div class="position-relative">
                                <h5 class="text-white font-size-20">{{ getSetting('app_name') }}</h5>
                                <p class="text-white-50 mb-0">Masukkan email yang terdaftar untuk mereset password</p>
                                <a href="{{ route('login') }}" class="logo logo-admin mt-4">
                                    <img src="{{ asset('storage/images/settings/' . getSetting('app_logo')) }}" alt=""
                                        height="60">
                                </a>
                            </div>
                        </div>
                        <div class="card-body pt-5">
                            <div class="p-2">
                                @include('administrator.layout.partials.flash-alerts')
                                <form class="form-horizontal login-form" method="post"
                                    action="{{ route('password.email') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email <span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" id="email"
                                            value="{{ old('email') }}" placeholder="Masukkan email terdaftar"
                                            autocomplete="email" autofocus>
                                    </div>

                                    <div class="mt-3">
                                        <button class="btn btn-primary w-100 waves-effect waves-light" type="submit">
                                            Kirim
                                        </button>
                                    </div>

                                    <div class="mt-3 text-center">
                                        <a href="{{ route('login') }}" class="text-muted">
                                            <i class="mdi mdi-arrow-left me-1"></i> Kembali ke Login
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 text-center">
                        <p>{{ getSetting('app_copyright') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .login-form .form-label {
            color: #343a40;
        }

        .login-form .form-control {
            color: #343a40;
        }

        .login-form .form-control::placeholder {
            color: #adb5bd;
            opacity: 1;
        }
    </style>
@endpush
