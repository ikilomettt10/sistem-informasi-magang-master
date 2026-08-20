@extends('administrator.layout.main')

@section('content')

    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div class="d-flex gap-2 flex-wrap">
                            @can('create', App\Models\User::class)
                                <a href="javascript:void(0);" onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i>
                                    Tambah</a>
                            @endcan
                            @can('viewAny', App\Models\User::class)
                                <a href="{{ route('apps.users.export') }}" class="btn btn-success">
                                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                                </a>
                            @endcan
                        </div>
                        <div class="d-flex gap-2 flex-column flex-md-row" style="min-width: 220px;">
                            <select id="filter_role" class="form-select" autocomplete="off">
                                <option value="">Semua Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ formatRoleName($role->name) }}">{{ formatRoleName($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>
                    @include('administrator.layout.partials.flash-alerts')
                    @if ($jurusanMissing ?? false)
                        <div class="alert alert-warning" role="alert">
                            Akun Koordinator Magang belum tertaut ke data dosen/jurusan, sehingga daftar pengguna tidak dapat ditampilkan.
                            Hubungkan akun ini ke data dosen yang memiliki jurusan, lalu muat ulang halaman.
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3"
                                                    style="width: 40px; height: 40px; border-radius: 50%;overflow: hidden">
                                                    <img src="{{ userAvatarUrl($item->image, $item->name) }}"
                                                        width="100%">
                                                </div>
                                                <div>
                                                    <strong>{{ ucfirst($item->name) }}</strong>
                                                    <p class="m-0 p-0 text-muted small">{{ $item->username }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ implode(', ', collect($item->getRoleNames())->map(fn ($role) => formatRoleName($role))->toArray()) }}</td>
                                        <td>
                                            @can('update-users')
                                                <button
                                                    data-id="{{ $item->id }}" data-url="{{ route('apps.users.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                    class="btn btn-outline-primary btn-sm mx-1 my-1" title="Edit">
                                                    <i class="bx bx-edit-alt"></i>
                                                </button>
                                            @endcan
                                            @can('delete-users')
                                                <button
                                                    data-url="{{ route('apps.users.delete', $item->id) }}" onclick="hapusUser(event, this.dataset.url)"
                                                    class="btn btn-outline-dark btn-sm mx-1 my-1" title="Hapus">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            @endcan
                                            @if (session('switchRoles') === 'Super_Admin')
                                                <form action="{{ route('apps.login-as-user', $item->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary mx-1 my-1"
                                                        title="Login sebagai user">
                                                        <i class="bx bx-log-in-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('administrator.user.partials.modal')

    <script type="application/json" id="user-form-config">@json($userFormConfig ?? [])</script>
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
