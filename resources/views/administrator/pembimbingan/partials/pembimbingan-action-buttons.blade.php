{{-- Tombol Cetak: tampil jika sudah dipublikasikan atau Super_Admin/Koordinator --}}
@if ($punyaPembimbingan)
    @if (
        (($isPembimbinganDipublikasikan ?? false) && in_array(activeRole(), ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin'])) ||
        in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'])
    )
        <a href="{{ route('apps.cetak.pembimbingan.pdf', isset($mahasiswa) ? ['id_mahasiswa' => $mahasiswa->id] : []) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-info btn-sm">
            <i class="mdi mdi-printer"></i> Cetak Pembimbingan
        </a>
    @endif
@endif

{{-- Tombol Publish: tampil jika semua disetujui & belum dipublish --}}
@isset($mahasiswa)
    @if ($punyaPembimbingan && $isSemuaDisetujui && !($isPembimbinganDipublikasikan ?? false))
        @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']))
            <button type="button" class="btn btn-warning btn-sm"
                data-id="{{ $mahasiswa->id }}"
                data-nama="{{ $mahasiswa->nama_mhs }}"
                data-url="{{ route('apps.pembimbingan.publish', $mahasiswa->id) }}"
                onclick="publishPembimbingan(this.dataset.id, this.dataset.nama, this.dataset.url)">
                <i class="mdi mdi-publish"></i> Publish Pembimbingan
            </button>
        @endif
    @endif

    {{-- Tombol Batalkan Publish --}}
    @if ($isPembimbinganDipublikasikan ?? false)
        @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']))
            <button type="button" class="btn btn-secondary btn-sm"
                data-id="{{ $mahasiswa->id }}"
                data-nama="{{ $mahasiswa->nama_mhs }}"
                data-url="{{ route('apps.pembimbingan.unpublish', $mahasiswa->id) }}"
                onclick="unpublishPembimbingan(this.dataset.id, this.dataset.nama, this.dataset.url)">
                <i class="mdi mdi-publish-off"></i> Batalkan Publish
            </button>
        @endif
    @endif
@endisset

{{-- Tombol Setujui Semua --}}
@isset($mahasiswa)
    @if ($punyaPembimbingan && !$isSemuaDisetujui)
        @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']))
            <button type="button" class="btn btn-primary btn-sm"
                data-id="{{ $mahasiswa->id }}"
                data-nama="{{ $mahasiswa->nama_mhs }}"
                data-url="{{ route('apps.pembimbingan.approve-all', $mahasiswa->id) }}"
                onclick="approveAllPembimbingan(this.dataset.id, this.dataset.nama, this.dataset.url)">
                <i class="mdi mdi-check-all"></i> Setujui Semua
            </button>
        @endif
    @endif
@endisset

{{-- Tombol Tambah Pembimbingan --}}
@isset($mahasiswa)
    @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
        <button class="btn btn-primary btn-sm" onclick="tambahData()">
            <i class="bx bx-plus"></i> Tambah Pembimbingan
        </button>
    @endif
@else
    @if (in_array(activeRole(), ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin']))
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" onclick="tambahData()">
            <i class="bx bx-plus"></i> Tambah Pembimbingan
        </button>
    @endif
@endisset
