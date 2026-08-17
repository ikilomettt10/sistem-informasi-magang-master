@can('publish-visitasi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-muted small">
            Penugasan yang belum dipublish. Dosen tidak dapat melihat penugasan ini hingga dipublish.
        </div>
        @if ($antrianPublish->count() > 0)
            <button class="btn btn-primary btn-sm" onclick="publishSemua()">
                <i class="bx bx-send me-1"></i> Publish Semua
            </button>
        @endif
    </div>
@endcan

@if ($antrianPublish->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bx bx-check-circle fs-1 text-success d-block mb-2"></i>
        <p class="mb-0">Semua penugasan sudah dipublish.</p>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="25%">Dosen Visitor</th>
                    <th width="25%">Perusahaan</th>
                    <th width="20%">Kelompok</th>
                    <th width="12%">Tgl Penugasan</th>
                    <th width="13%">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-antrian">
                @foreach ($antrianPublish as $index => $visitasi)
                    <tr id="row-antrian-{{ $visitasi->id }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <p class="m-0 fw-semibold text-dark">{{ $visitasi->dosen->nama_dosen }}</p>
                            <p class="m-0 small text-muted">NIDN: {{ $visitasi->dosen->nidn ?? '-' }}</p>
                        </td>
                        <td>
                            <p class="m-0 fw-semibold text-dark">{{ $visitasi->perusahaan->nama_perusahaan }}</p>
                        </td>
                        <td>
                            <p class="m-0">{{ $visitasi->kelompokMagang->nama_kelompok ?? '-' }}</p>
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($visitasi->tanggal_penugasan)->format('d/m/Y') }}
                        </td>
                        <td>
                            <button class="btn btn-primary btn-sm"
                                type="button"
                                data-id="{{ $visitasi->id }}"
                                onclick="publishSatu(this.dataset.id)"
                                title="Publish">
                                <i class="bx bx-send"></i> Publish
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div id="visitasi-publish-meta" class="d-none"
    data-publish-url="{{ url('apps/visitasi') }}"
    data-publish-semua-url="{{ route('apps.visitasi.publish-semua') }}"></div>
