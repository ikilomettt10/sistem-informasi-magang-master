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
                                <p class="text-white-50 mb-0">Buat password baru untuk akun Anda</p>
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
                                    action="{{ route('password.update') }}">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $token }}">

                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email <span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" id="email"
                                            value="{{ old('email', $email) }}" placeholder="Email akun Anda"
                                            autocomplete="email">
                                    </div>

                                    <div class="form-group position-relative mb-3">
                                        <label class="form-label" for="password">Password Baru <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" name="password" id="password" type="password"
                                            placeholder="Masukkan password baru" autocomplete="new-password" />
                                        <span id="togglePassword"
                                            class="profile-views bx bx-show-alt position-absolute"
                                            style="font-size: 16px; right: 10px; top: 50px; transform: translateY(-50%); cursor: pointer"></span>
                                    </div>

                                    <div class="form-group position-relative mb-3">
                                        <label class="form-label" for="password_confirmation">Konfirmasi Password <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" name="password_confirmation"
                                            id="password_confirmation" type="password"
                                            placeholder="Ulangi password baru" autocomplete="new-password" />
                                        <span id="togglePasswordConfirm"
                                            class="profile-views bx bx-show-alt position-absolute"
                                            style="font-size: 16px; right: 10px; top: 50px; transform: translateY(-50%); cursor: pointer"></span>
                                    </div>

                                    <div class="mt-3">
                                        <button class="btn btn-primary w-100 waves-effect waves-light" type="submit">
                                            Simpan Password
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

@section('js')
    <script>
        function bindToggle(toggleId, inputId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);
            if (!toggle || !input) return;
            toggle.addEventListener('click', function() {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                this.classList.toggle('bx-show-alt');
                this.classList.toggle('bx-hide');
            });
        }
        bindToggle('togglePassword', 'password');
        bindToggle('togglePasswordConfirm', 'password_confirmation');
    </script>
@endsection
