<br>
<h5 class="fw-bold m-0">Data Kelompok Magang</h5>
<p class="detail-subtitle small">Informasi anggota kelompok magang kerja industri</p>
<hr>

<div class="ms-3">
    @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.rentang-magang')

    <div class="mb-3">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2 mb-2">
            <label class="form-label mb-0">Anggota Kelompok</label>
            @if ($showInviteAnggota)
                <button type="button"
                    class="btn btn-sm btn-primary waves-effect waves-light align-self-sm-auto"
                    @if ($canKirimUndanganAnggota) data-bs-toggle="modal"
                        data-bs-target="#modalInviteAnggota" @endif
                    id="btnInviteAnggota"
                    @disabled($isKuotaKelompokPenuh)
                    @if ($isKuotaKelompokPenuh) title="Kuota kelompok sudah penuh (maksimal {{ $maxAnggotaKelompok }} mahasiswa)" @endif
                    data-search-url="{{ route('apps.pendaftaran-magang-mahasiswa.cari-mahasiswa', $kelompok) }}"
                    data-invite-url="{{ route('apps.pendaftaran-magang-mahasiswa.invite', $kelompok) }}"
                    data-mulai-tersimpan="{{ ($isMulaiMagangTersimpan ?? false) ? '1' : '0' }}">
                    <i class="bx bx-user-plus"></i> Undang Anggota
                </button>
            @endif
        </div>
        <div class="table-responsive anggota-kelompok-wrap">
            <table class="table table-bordered table-sm mb-0 anggota-kelompok-table">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Keanggotaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggota as $member)
                        <tr class="anggota-kelompok-row">
                            <td data-label="No">{{ $loop->iteration }}</td>
                            <td data-label="NIM">{{ $member->nim }}</td>
                            <td data-label="Nama Mahasiswa">{{ $member->nama_mhs }}</td>
                            <td data-label="Program Studi">{{ $member->programStudi->nama ?? '-' }}</td>
                            <td data-label="Keanggotaan">{{ kelompokMagangKeanggotaanLabel($member->id, $kelompok, $mahasiswa) }}</td>
                        </tr>
                    @endforeach
                    @unless ($isUndanganDetail ?? false)
                    @foreach ($undanganMenunggu as $undangan)
                        @php
                            $invitee = $undangan->mahasiswa;
                        @endphp
                        <tr class="table-warning anggota-kelompok-row">
                            <td data-label="No">{{ $anggota->count() + $loop->iteration }}</td>
                            <td data-label="NIM">{{ $invitee?->nim ?? '-' }}</td>
                            <td data-label="Nama Mahasiswa">{{ $invitee?->nama_mhs ?? '-' }}</td>
                            <td data-label="Program Studi">{{ $invitee?->programStudi?->nama ?? '-' }}</td>
                            <td data-label="Keanggotaan"><span class="badge bg-warning-subtle text-warning">Menunggu
                                    Konfirmasi</span></td>
                        </tr>
                    @endforeach
                    @endunless
                </tbody>
            </table>
        </div>
        @unless ($isUndanganDetail ?? false)
        @if ($kelompok && ($isKelompokIndividu ?? false))
            <p id="pendaftaranAnggotaNote" class="small text-info mt-2 mb-0" data-lengkap="true">
                <i>Perusahaan ini hanya menerima 1 mahasiswa (individu), tidak perlu mengundang
                    anggota.</i>
            </p>
        @elseif ($kelompok && ! $isAnggotaLengkap)
            <p id="pendaftaranAnggotaNote" class="small text-danger mt-2 mb-0"
                data-lengkap="false">
                <i>Anggota belum memenuhi jumlah minimal kelompok
                    ({{ $jumlahAnggota }}/{{ $minAnggotaKelompok }} anggota). Undang anggota untuk
                    melengkapi kelompok.</i>
            </p>
        @elseif ($kelompok && $isAnggotaLengkap)
            <p id="pendaftaranAnggotaNote" class="small text-success mt-2 mb-0" data-lengkap="true">
                <i>Jumlah anggota minimal kelompok sudah terpenuhi
                    ({{ $jumlahAnggota }}/{{ $minAnggotaKelompok }} anggota).</i>
            </p>
        @endif
        @if ($kelompok && ! ($isKelompokIndividu ?? false) && ($canEditDataKelompok ?? false))
            <p class="small text-muted mt-1 mb-0">
                @if ($isKetua && ! $isKuotaKelompokPenuh && ($isMulaiMagangTersimpan ?? false))
                    Anda masih dapat mengundang anggota lain hingga kuota kelompok terpenuhi,
                    kuota kelompok saat ini {{ $jumlahSlotTerpakai }}/{{ $maxAnggotaKelompok }}
                    mahasiswa
                    @if ($jumlahUndanganMenunggu > 0)
                        ({{ $jumlahUndanganMenunggu }} undangan menunggu konfirmasi)
                    @endif
                    .
                @elseif ($isKuotaKelompokPenuh)
                    Kuota kelompok sudah penuh
                    ({{ $jumlahSlotTerpakai }}/{{ $maxAnggotaKelompok }} mahasiswa).
                @else
                    Kuota kelompok: {{ $jumlahSlotTerpakai }}/{{ $maxAnggotaKelompok }} mahasiswa
                    @if ($jumlahUndanganMenunggu > 0)
                        ({{ $jumlahUndanganMenunggu }} undangan menunggu konfirmasi)
                    @endif
                    .
                @endif
            </p>
        @endif
        @endunless
        @if (($isUndanganDetail ?? false) && ($canEditDataKelompok ?? false))
            <p class="small text-muted mt-2 mb-0">
                Kuota kelompok: {{ $jumlahSlotTerpakai }}/{{ $maxAnggotaKelompok }} mahasiswa
            </p>
        @endif
    </div>

    @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.pemberkasan')

    @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.form-actions')
</div>
