@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                @include('administrator.jadwal-ujian.partials.nav-tabs', ['activeTab' => 'revisi', 'ujianMagang' => $ujianMagang])

                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">Revisi Ujian — {{ $ujianMagang->magang->mahasiswa->nama_mhs ?? '-' }}</h5>
                            <p class="text-muted small mb-0">
                                {{ $ujianMagang->magang->mahasiswa->nim ?? '-' }} &bull;
                                {{ $ujianMagang->magang->mahasiswa->programStudi->nama ?? '-' }}
                            </p>
                        </div>
                        <div class="d-flex gap-2 flex-wrap mt-2 mt-md-0">
                            @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) && in_array($ujianMagang->status, ['revisi', 'selesai']))
                                @if (! $ujianMagang->published_at)
                                    {{-- Belum publish --}}
                                    @if ($semuaDisetujui)
                                        <button type="button" class="btn btn-primary btn-sm"
                                            data-url="{{ route('apps.jadwal-ujian.publish', $ujianMagang->id) }}"
                                            onclick="publishRevisi(this.dataset.url)">
                                            <i class="mdi mdi-check-decagram me-1"></i> Publish Surat Revisi
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled
                                            title="Selesaikan semua revisi terlebih dahulu">
                                            <i class="mdi mdi-check-decagram me-1"></i> Publish Surat Revisi
                                        </button>
                                    @endif
                                @elseif (! $ujianMagang->hasil_ujian)
                                    {{-- Sudah publish, nilai belum ada → bisa unpublish --}}
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                        data-url="{{ route('apps.jadwal-ujian.unpublish', $ujianMagang->id) }}"
                                        onclick="unpublishRevisi(this.dataset.url)">
                                        <i class="mdi mdi-undo me-1"></i> Batal Publish
                                    </button>
                                @endif
                            @endif


                        </div>
                    </div>

                    {{-- Ringkasan progress --}}
                    <div class="row mb-3">
                        <div class="col-md-4 col-4">
                            <div class="border rounded p-3 text-center">
                                <div class="fs-4 fw-bold text-primary">{{ $totalRevisi }}</div>
                                <div class="text-muted small">Total Revisi</div>
                            </div>
                        </div>
                        <div class="col-md-4 col-4">
                            <div class="border rounded p-3 text-center">
                                <div class="fs-4 fw-bold text-success">{{ $totalDisetujui }}</div>
                                <div class="text-muted small">Disetujui</div>
                            </div>
                        </div>
                        <div class="col-md-4 col-4">
                            <div class="border rounded p-3 text-center">
                                <div class="fs-4 fw-bold {{ ($totalRevisi - $totalDisetujui) > 0 ? 'text-warning' : 'text-success' }}">
                                    {{ $totalRevisi - $totalDisetujui }}
                                </div>
                                <div class="text-muted small">Menunggu</div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel revisi --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="tabelRevisi">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="18%">Halaman</th>
                                    <th>Catatan Revisi</th>
                                    <th width="14%" class="text-center">Status</th>
                                    @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) && $ujianMagang->status === 'revisi' && ! $ujianMagang->published_at)
                                        <th width="14%" class="text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="revisi-tbody">
                                @forelse ($revisis as $revisi)
                                    <tr id="row-revisi-{{ $revisi->id }}">
                                        <td class="text-center">{{ $revisi->nomor_urut }}</td>
                                        <td class="td-halaman">{{ $revisi->halaman }}</td>
                                        <td class="td-catatan" style="white-space: pre-line; word-break: break-word; overflow-wrap: break-word;">{{ $revisi->catatan_revisi }}</td>
                                        <td class="text-center">
                                            @if ($revisi->status === 'disetujui')
                                                <span class="badge bg-success">✓ Disetujui</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @endif
                                        </td>
                                        @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) && $ujianMagang->status === 'revisi' && ! $ujianMagang->published_at)
                                            <td class="text-center py-2">
                                            <button type="button" class="btn btn-sm btn-outline-success me-1"
                                                title="{{ $revisi->status === 'disetujui' ? 'Batalkan Persetujuan' : 'Setujui' }}"
                                                data-url="{{ route('apps.jadwal-ujian.revisi.setujui', [$ujianMagang->id, $revisi->id]) }}"
                                                data-status="{{ $revisi->status }}"
                                                onclick="setujuiRevisi(this.dataset.url, this.dataset.status)">
                                                    <i class="mdi mdi-{{ $revisi->status === 'disetujui' ? 'undo' : 'check' }}"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    title="Hapus"
                                                    data-url="{{ route('apps.jadwal-ujian.revisi.destroy', [$ujianMagang->id, $revisi->id]) }}"
                                                    onclick="hapusRevisi(this.dataset.url)">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr id="row-empty">
                                        <td colspan="{{ in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) && $ujianMagang->status === 'revisi' && ! $ujianMagang->published_at ? 5 : 4 }}"
                                            class="text-center text-muted py-4">
                                            <i class="mdi mdi-clipboard-text-off fs-3 d-block mb-2"></i>
                                            Belum ada catatan revisi.
                                        </td>
                                    </tr>
                                @endforelse

                                {{-- Inline row input (hanya saat revisi dan belum publish) --}}
                                @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) && $ujianMagang->status === 'revisi' && ! $ujianMagang->published_at)
                                    {{-- Tombol + di baris terakhir --}}
                                    <tr id="row-add-btn">
                                        <td colspan="5" class="text-center py-2">
                                            <button type="button" class="btn btn-sm btn-outline-success"
                                                onclick="tampilkanRowInput()"
                                                id="btnTambahRevisi">
                                                <i class="mdi mdi-plus me-1"></i> Tambah Baris Revisi
                                            </button>
                                        </td>
                                    </tr>

                                    {{-- Inline input row (tersembunyi awalnya) --}}
                                    <tr id="row-input" style="display:none; background:#f8fff9;">
                                        <td class="text-center text-muted">-</td>
                                        <td>
                                            <input type="text" id="input-halaman" class="form-control form-control-sm"
                                                placeholder="Contoh: 20, 31-35">
                                        </td>
                                        <td>
                                            <textarea id="input-catatan" class="form-control form-control-sm" rows="2"
                                                placeholder="Tuliskan catatan revisi..."></textarea>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">-</span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-success me-1"
                                                data-url="{{ route('apps.jadwal-ujian.revisi.store', $ujianMagang->id) }}"
                                                onclick="simpanRevisiInline(this.dataset.url)">
                                                <i class="mdi mdi-content-save"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-secondary"
                                                onclick="batalkanRowInput()">
                                                <i class="mdi mdi-close"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <br>

                    @include('administrator.jadwal-ujian.partials.dokumen-dokumen', ['ujianMagang' => $ujianMagang])

                </div>{{-- card-body --}}
            </div>{{-- card --}}
        </div>{{-- col --}}
    </div>{{-- row --}}
@endsection

@push('scripts')
    <script src="{{ URL::asset('mods/mod_jadwal_ujian.js') }}"></script>
@endpush
