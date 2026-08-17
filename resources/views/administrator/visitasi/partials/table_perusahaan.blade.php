<h5 class="mb-3">Perusahaan yang Ditugaskan</h5>

@include('administrator.layout.partials.flash-alerts')
<div class="table-responsive">
    <table class="table table-striped" id="datatable"
        data-empty-table="Belum ada perusahaan yang ditugaskan untuk visitasi.">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="40%">Nama Perusahaan</th>
                <th width="15%">Status</th>
                <th width="20%">Tanggal Visitasi</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($visitasis as $index => $visitasi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="m-0 mb-0 fw-semibold text-dark">{{ $visitasi->perusahaan->nama_perusahaan }}</p>
                                <p class="m-0 p-0 small text-muted">{{ $visitasi->perusahaan->alamat }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        @switch($visitasi->status_visitasi)
                            @case('ditugaskan')
                                <span class="badge bg-secondary rounded-pill px-3 py-1">Ditugaskan</span>
                            @break

                            @case('selesai')
                                <span class="badge bg-success rounded-pill px-3 py-1">Selesai</span>
                            @break
                        @endswitch
                    </td>
                    <td>
                        @if ($visitasi->tanggal_visitasi)
                            {{ \Carbon\Carbon::parse($visitasi->tanggal_visitasi)->format('d/m/Y') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('apps.visitasi.perusahaan', $visitasi->id) }}"
                            class="btn btn-outline-info btn-sm mx-1 my-1" title="Lihat Detail">
                            <i class="bx bx-show"></i> Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
