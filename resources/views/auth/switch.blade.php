@extends('administrator.layout.base')

@section('app')
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                @foreach ($roles as $role)
                    @php($label = $roleLabels[$role] ?? null)
                    @if ($label)
                        <div class="col-lg-4 mb-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="{{ $label['icon'] }} card-icon"></i>
                                    <h5 class="card-title mt-3">{{ $label['title'] }}</h5>
                                    <p class="card-text">{{ $label['description'] }}</p>
                                    <a href="{{ route('apps.switcher', ['role' => $role]) }}"
                                        class="btn btn-primary">Masuk</a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection
