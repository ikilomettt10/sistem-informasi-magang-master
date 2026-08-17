{{-- Tombol Setujui Semua: tampil jika ada logbook & belum semua disetujui --}}
@if ($punyaLogbook && !$isSemuaDisetujui && isset($mahasiswa))
    @if (in_array(activeRole(), ['Pembimbing_Lapang', 'Koordinator_Magang', 'Super_Admin']))
        <button type="button" class="btn btn-success btn-sm"
            data-id="{{ $mahasiswa->id }}"
            data-nama="{{ $mahasiswa->nama_mhs }}"
            data-url="{{ route('apps.logbook.approve-all', $mahasiswa->id) }}"
            onclick="approveAllLogbook(this.dataset.id, this.dataset.nama, this.dataset.url)">
            <i class="mdi mdi-check-all"></i> Setujui Semua
        </button>
    @endif
@endif

{{-- Tombol Publish: tampil jika semua disetujui & belum dipublikasikan, khusus Pembimbing Lapang --}}
@if ($punyaLogbook && $isSemuaDisetujui && !($isLogbookDipublikasikan ?? false) && isset($mahasiswa))
    @if (in_array(activeRole(), ['Pembimbing_Lapang', 'Koordinator_Magang', 'Super_Admin']))
        <button type="button" class="btn btn-warning btn-sm"
            data-id="{{ $mahasiswa->id }}"
            data-nama="{{ $mahasiswa->nama_mhs }}"
            data-url="{{ route('apps.logbook.publish', $mahasiswa->id) }}"
            onclick="publishLogbook(this.dataset.id, this.dataset.nama, this.dataset.url)">
            <i class="mdi mdi-publish"></i> Publish Logbook
        </button>
    @endif
@endif

{{-- Tombol Batalkan Publish: tampil jika sudah dipublikasikan --}}
@if (($isLogbookDipublikasikan ?? false) && isset($mahasiswa))
    @if (in_array(activeRole(), ['Pembimbing_Lapang', 'Koordinator_Magang', 'Super_Admin']))
        <button type="button" class="btn btn-secondary btn-sm"
            data-id="{{ $mahasiswa->id }}"
            data-nama="{{ $mahasiswa->nama_mhs }}"
            data-url="{{ route('apps.logbook.unpublish', $mahasiswa->id) }}"
            onclick="unpublishLogbook(this.dataset.id, this.dataset.nama, this.dataset.url)">
            <i class="mdi mdi-publish-off"></i> Batalkan Publish
        </button>
    @endif
@endif

{{-- Tombol Cetak: tampil jika sudah dipublikasikan (Mahasiswa, Koordinator, Admin)
     atau Super_Admin / Koordinator_Magang bisa cetak kapan saja asal ada logbook --}}
@if ($punyaLogbook)
    @if (
        (($isLogbookDipublikasikan ?? false) && in_array(activeRole(), ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin'])) ||
        (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
    )
        <a href="{{ route('apps.cetak.logbook.pdf', isset($mahasiswa) ? ['id_mahasiswa' => $mahasiswa->id] : []) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-info btn-sm">
            <i class="mdi mdi-printer"></i> Cetak Logbook
        </a>
    @endif
@endif

{{-- Tombol Tambah Logbook --}}
@if (in_array(activeRole(), ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin']))
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" onclick="tambahData()">
        <i class="bx bx-plus"></i> Tambah Logbook
    </button>
@endif
