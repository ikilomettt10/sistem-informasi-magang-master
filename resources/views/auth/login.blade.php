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
                                <p class="text-white-50 mb-0">Masuk untuk melanjutkan</p>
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
                                    action="{{ route('login.process') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label" for="username">Username <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="username" id="username"
                                            value="{{ old('username') }}" placeholder="username">
                                    </div>

                                    <div class="form-group position-relative mb-3">
                                        <label class="form-label" for="passwordInput">Password <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" name="password" id="passwordInput" type="password"
                                            placeholder="Masukkan password" />
                                        <span id="togglePassword"
                                            class="profile-views bx bx-show-alt position-absolute"
                                            style="font-size: 16px; right: 10px; top: 50px; transform: translateY(-50%); cursor: pointer"></span>
                                    </div>

                                    <div class="mt-3">
                                        <button class="btn btn-primary w-100 waves-effect waves-light"
                                            type="submit">Log In</button>
                                    </div>

                                    <div class="mt-3 text-center">
                                        <a href="{{ route('password.request') }}" class="text-muted">
                                            <small>Lupa Password?</small>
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

@section('js')
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('passwordInput');
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            this.classList.toggle('bx-show-alt');
            this.classList.toggle('bx-hide');
        });
    </script>
@endsection
