@extends('administrator.layout.main')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-12">
            <div class="text-center">
                <h4>Buku Panduan</h4>
                @if ($guide && $guide->value)
                    <p class="text-muted">Baca atau
                        <a href="{{ asset('storage/images/settings/' . $guide->value) }}" download="{{ $guide->value }}"
                            target="_blank" class="text-primary"><i class="bx bx-download"></i> Download </a>
                        Petunjuk penggunaan aplikasi {{ getSetting('app_name') }}
                    </p>
                @else
                    <p class="text-muted">Buku panduan belum tersedia. Silakan upload melalui menu Pengaturan.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    @if ($guide && $guide->value)
                        <iframe src="{{ asset('storage/images/settings/' . $guide->value) }}" width="100%"
                            height="800px"></iframe>
                    @else
                        <div class="text-center py-5">
                            <img src="{{ URL::asset('build/images/maintenance.png') }}" height="200" alt="No Data">
                            <p class="text-muted mt-3">Buku panduan belum diupload.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
