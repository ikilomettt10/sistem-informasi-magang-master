<div class="card detail-page">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <h5 class="fw-bold mb-1">Validasi Persyaratan Magang</h5>
                <div class="d-flex gap-2 small detail-meta">
                    <span><strong class="text-primary">Politeknik Negeri Banyuwangi</strong>
                        - {{ ($p = $detailMahasiswa->resolvePeriodeMagang()) ? 'Magang '.$p->label : '-' }}</span>
                </div>
            </div>
            <span class="badge rounded-pill fs-6 mt-2 mt-md-0 {{ $persyaratanStatus['class'] }}">
                {{ $persyaratanStatus['label'] }}
            </span>
        </div>
        <hr style="border: 1.5px solid #a1a1a1;">

        <h5 class="fw-bold m-0">Informasi</h5>
        <p class="detail-subtitle mb-0 small">Informasi umum mahasiswa</p>
        <hr>
        <table class="ms-3 detail-info-table" cellpadding="4">
            <tr>
                <th>Nama</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->nama_mhs ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIM</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->nim ?? '-' }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->programStudi?->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Semester/Th. Akademik</th>
                <td>:</td>
                <td>{{ $semesterAkademik }}</td>
            </tr>
            <tr>
                <th>Alamat di Banyuwangi</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->alamat ?: '-' }}</td>
            </tr>
            <tr>
                <th>Nomor Ponsel</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->telp ?: '-' }}</td>
            </tr>
            <tr>
                <th>Alamat Asal</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->alamat ?: '-' }}</td>
            </tr>
            <tr>
                <th>Nomor Ponsel Wali</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->telp_dosen_wali ?: '-' }}</td>
            </tr>
            <tr>
                <th>Dosen Pembimbing</th>
                <td>:</td>
                <td>{{ $detailMahasiswa->dosen_wali ?: '-' }}</td>
            </tr>
        </table>
        <br>

        @include('administrator.layout.partials.flash-alerts')
        <br>
        <h5 class="fw-bold m-0">Persyaratan - Persyaratan</h5>
        <p class="detail-subtitle small">Semua persyaratan magang kerja industri yang divalidasi Admin Prodi</p>
        <hr>

        @foreach ($persyaratanGroups as $group)
            <h5 class="fw-bold m-0">{{ $group['kode_dokumen'] }}</h5>
            <p class="detail-subtitle small">{{ $group['judul'] }}</p>
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Persyaratan</th>
                            <th width="20%" class="text-center">Status</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($group['items'] as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item['deskripsi'] }}</td>
                                <td class="text-center">
                                    @if ($item['is_validated'])
                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            <i class="bx bx-check"></i> Tervalidasi
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                                            Belum Divalidasi
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @can('validate-pemberkasan')
                                        <button type="button"
                                            class="btn btn-sm {{ $item['is_validated'] ? 'btn-success' : 'btn-outline-success' }}"
                                            title="{{ $item['is_validated'] ? 'Batalkan Validasi' : 'Validasi' }}"
                                            data-url="{{ route('apps.persyaratan-magang.validasi', $detailMahasiswa) }}"
                                            data-kode="{{ $item['kode'] }}"
                                            data-deskripsi="{{ $item['deskripsi'] }}"
                                            data-validated="{{ $item['is_validated'] ? 1 : 0 }}"
                                            onclick="validasiPersyaratan(this)">
                                            <i class="bx {{ $item['is_validated'] ? 'bx-check-double' : 'bx-check' }}"></i>
                                        </button>
                                    @else
                                        -
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</div>
