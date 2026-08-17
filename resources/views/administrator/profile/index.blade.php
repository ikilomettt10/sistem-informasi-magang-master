@extends('administrator.layout.main')
@push('css')
    <link href="{{ URL::asset('build/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endpush
@section('content')
    <style>
        .form-control:disabled {
            background-color: #eff2f7;
        }
    </style>
    <div class="row">
        <div class="col-sm-12 col-md-4">
            <h5 class="m-0">Informasi Profile</h5>
            <p class="text-muted font-size-13">Perbarui informasi profile</p>
        </div>
        <div class="col-sm-12 col-md-8">
            @include('administrator.layout.partials.flash-alerts')
            <form action="{{ route('apps.profile.update', $profile->id) }}" method="post" enctype="multipart/form-data"
                id="formProfileInfo">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div style="width: 175px; height: 175px; overflow: hidden; border-radius: 50%; border: 1px; border-color: lightslategrey"
                            class="d-block mx-auto">
                            <img src="{{ userAvatarUrl($profile->image, $profile->name) }}" alt="" class="w-100">
                        </div>
                        <div class="d-flex justify-content-center">
                            <label for="fileInput" class="text-center p-0">
                                <input type="file" id="fileInput" class="d-none" name="fileImage"
                                    onchange="this.form.submit()">
                                <div class="btn btn-primary btn-sm mt-2 small"><i class="bx bx-camera small"></i> Ubah Foto</div>
                            </label>
                        </div>
                        <p class="text-center small text-muted fst-italic">
                            Unggah foto profil dalam format
                            <br>
                            JPG/JPEG/PNG
                        </p>
                        <div class="row">
                            @if ($profile->userable instanceof \App\Models\Dosen)
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Jenis Nomor <span class="text-danger">*</span></label>
                                        <select name="jenis_nomor" class="form-control" required>
                                            @foreach (jenisNomorDosenLabels() as $value => $label)
                                                <option value="{{ $value }}" @selected(old('jenis_nomor', $profile->userable->jenis_nomor ?? 'nip') === $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Nomor <span class="text-danger">*</span></label>
                                        <input type="text" name="nip" class="form-control" required
                                            inputmode="numeric" pattern="\d{8,20}" maxlength="20"
                                            value="{{ old('nip', $profile->userable->nip ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">NIDN</label>
                                        <input type="text" name="nidn" class="form-control"
                                            value="{{ old('nidn', $profile->userable->nidn ?? '') }}">
                                    </div>
                                </div>
                            @endif
                            @if ($profile->hasRole('Mahasiswa'))
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">NIM <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" disabled
                                            value="{{ $profile->userable->nim ?? '' }}">
                                    </div>
                                </div>
                            @endif
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <div class="mb-3">
                                    <label class="fw-bold">Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $profile->userable->nama_mhs ?? ($profile->userable->nama_dosen ?? ($profile->userable->nama_perusahaan ?? $profile->name)) }}">
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <div class="mb-3">
                                    <label class="fw-bold">Username <span class="text-danger">*</span></label>
                                    @if ($profile->userable instanceof \App\Models\Dosen)
                                        <input type="text" name="username" class="form-control" required
                                            value="{{ old('username', $profile->username) }}">
                                    @else
                                        <input type="text" class="form-control" disabled value="{{ $profile->username }}">
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <div class="mb-3">
                                    <label class="fw-bold">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $profile->userable->email ?? $profile->email }}">
                                </div>
                            </div>
                            @if ($profile->hasRole('Mahasiswa'))
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Kelas <span class="text-danger">*</span></label>
                                        <input type="text" name="kelas" class="form-control" required
                                            value="{{ $profile->userable->kelas ?? '' }}">
                                    </div>
                                </div>
                            @endif
                            @if (! ($profile->userable instanceof \App\Models\Perusahaan))
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Jurusan <span class="text-danger">*</span></label>
                                        @if ($profile->userable instanceof \App\Models\Dosen)
                                            <select name="id_jurusan" class="form-control" required>
                                                <option value="">Pilih Jurusan</option>
                                                @foreach ($jurusans as $item)
                                                    <option value="{{ $item->id }}" @selected((int) old('id_jurusan', $profile->userable->id_jurusan) === (int) $item->id)>
                                                        {{ $item->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input type="text" class="form-control" disabled
                                                value="{{ $profile->userable->programStudi->nama ?? '' }}">
                                        @endif
                                    </div>
                                </div>
                            @endif
                            @if ($profile->hasRole('Mahasiswa'))
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Semester <span class="text-danger">*</span></label>
                                        <select name="semester" class="form-control" required>
                                            <option value="">Pilih Semester</option>
                                            @foreach (\App\Models\Mahasiswa::SEMESTER_OPTIONS as $item)
                                                <option value="{{ $item }}" @selected(($profile->userable->semester ?? '') === $item)>
                                                    {{ $item }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <div class="mb-3">
                                    <label class="fw-bold">No. Telp <span class="text-danger">*</span></label>
                                    <input type="tel" name="telp" class="form-control"
                                        value="{{ $profile->userable->telp ?? '' }}">
                                </div>
                            </div>
                            @if (! ($profile->userable instanceof \App\Models\Perusahaan))
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select name="jenis_kelamin" class="form-control" required>
                                            <option value="">Pilih</option>
                                            <option value="L" @selected(($profile->userable->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                                            <option value="P" @selected(($profile->userable->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                            @if ($profile->hasRole('Mahasiswa'))
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3 position-relative">
                                        <label class="fw-bold">Dosen Wali <span class="text-danger">*</span></label>
                                        <input type="text" name="dosen_wali" id="dosen_wali" class="form-control"
                                            placeholder="Ketik atau pilih nama dosen wali" autocomplete="off" required
                                            value="{{ $profile->userable->dosen_wali ?? '' }}">
                                        <div id="dosen_wali_list" class="dropdown-menu w-100 shadow-sm"
                                            style="max-height: 240px; overflow-y: auto;">
                                            @foreach ($dosenList as $dosen)
                                                <button type="button" class="dropdown-item text-wrap dosen-wali-item"
                                                    data-nama="{{ $dosen->nama_dosen }}" data-telp="{{ $dosen->telp }}">
                                                    {{ $dosen->nama_dosen }}
                                                </button>
                                            @endforeach
                                            <span class="dropdown-item text-muted disabled d-none"
                                                id="dosen_wali_empty">Dosen tidak ditemukan</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">No. Telp Dosen Wali <span class="text-danger">*</span></label>
                                        <input type="tel" name="telp_dosen_wali" id="telp_dosen_wali" class="form-control"
                                            required value="{{ $profile->userable->telp_dosen_wali ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label class="fw-bold">Alamat <span class="text-danger">*</span></label>
                                        <textarea name="alamat" class="form-control" rows="2" required>{{ $profile->userable->alamat ?? '' }}</textarea>
                                    </div>
                                </div>
                            @endif
                            @if ($profile->userable instanceof \App\Models\Perusahaan)
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Nama Pembimbing Lapang <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_pl" class="form-control" required
                                            value="{{ old('nama_pl', $profile->userable->pembimbingLapang?->nama_pl ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">Nomor NIK Pembimbing <span class="text-danger">*</span></label>
                                        <input type="text" name="nik" class="form-control" required inputmode="numeric"
                                            pattern="\d+" maxlength="50"
                                            value="{{ old('nik', $profile->userable->pembimbingLapang?->nik ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label class="fw-bold">Alamat <span class="text-danger">*</span></label>
                                        <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $profile->userable->alamat ?? '') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label for="elm1" class="fw-bold">Deskripsi Perusahaan <span class="text-danger">*</span></label>
                                        <textarea name="deskripsi_perusahaan" id="elm1">{!! old('deskripsi_perusahaan', $profile->userable->deskripsi_perusahaan ?? '') !!}</textarea>
                                    </div>
                                </div>
                            @endif
                            @if ($profile->userable instanceof \App\Models\Dosen)
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label class="fw-bold">Alamat <span class="text-danger">*</span></label>
                                        <textarea name="alamat" class="form-control" rows="2" required>{{ $profile->userable->alamat ?? '' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label class="fw-bold">Bidang Keahlian</label>
                                        <select class="tagging-example form-control" multiple name="bidang_keahlian[]">
                                            @foreach ($bidangKeahlian as $item)
                                                <option value="{{ $item }}" selected>{{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="my-2 text-end">
                                <button class="btn btn-primary" type="submit"><i class="bx bx-save"></i> Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-sm-12 col-md-4">
            <h5 class="m-0">Ubah Kata Sandi</h5>
            <p class="text-muted font-size-13">Perbarui kata sandi</p>
        </div>
        <div class="col-sm-12 col-md-8">
            <form action="{{ route('apps.profile.update-password', $profile->id) }}" method="post">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="fw-bold">Kata Sandi Lama <span class="text-danger">*</span></label>
                            <input type="password" name="passwordOld" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Kata Sandi Baru <span class="text-danger">*</span></label>
                            <input type="password" name="passwordNew" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                            <input type="password" name="confirmPassword" class="form-control">
                        </div>
                        <div class="my-2 text-end">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@if ($profile->userable instanceof \App\Models\Perusahaan)
    @push('vendor')
        @include('administrator.layout.partials.assets.tinymce')
    @endpush
@endif

@section('js')
    <script src="{{ URL::asset('build/libs/select2/js/select2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#formProfileInfo').on('submit', function () {
                if (typeof tinymce !== 'undefined') {
                    tinymce.triggerSave();
                }
            });

            if ($('.tagging-example').length) {
                $('.tagging-example').select2({
                    tags: true,
                    placeholder: "Tambahkan Bidang Keahlian",
                    tokenSeparators: [','],
                });
            }

            const $dosenInput = $('#dosen_wali');
            const $dosenList = $('#dosen_wali_list');

            function filterDosenList() {
                const keyword = ($dosenInput.val() || '').toLowerCase();
                let visible = 0;

                $dosenList.find('.dosen-wali-item').each(function() {
                    const cocok = $(this).data('nama').toLowerCase().includes(keyword);
                    $(this).toggleClass('d-none', ! cocok);
                    if (cocok) visible++;
                });

                $('#dosen_wali_empty').toggleClass('d-none', visible > 0);
            }

            $dosenInput.on('focus input click', function() {
                filterDosenList();
                $dosenList.addClass('show');
            });

            $dosenList.on('click', '.dosen-wali-item', function() {
                $dosenInput.val($(this).data('nama'));
                $('#telp_dosen_wali').val($(this).attr('data-telp') || '');
                $dosenList.removeClass('show');
            });

            $(document).on('click', function(e) {
                if (! $(e.target).closest('#dosen_wali, #dosen_wali_list').length) {
                    $dosenList.removeClass('show');
                }
            });
        });
    </script>
@endsection
