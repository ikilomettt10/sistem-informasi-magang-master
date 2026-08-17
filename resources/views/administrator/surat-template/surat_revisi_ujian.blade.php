<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Revisi Ujian Magang</title>
    <style>
        @media print {
            @page { size: A4; }
            body { margin: 0 2cm !important; padding: 0; font-size: 11pt; }
            .no-print { display: none; }
            .page-break { page-break-after: always; }
        }
        .page-break { page-break-after: always; }
        body { font-family: 'Times New Roman', Times, serif; margin: 0 2cm; padding: 0; }
        .header-logo img { height: 1cm; width: 1cm; }
        .header-title { font-size: 10px; text-align: left; font-weight: bold; }
        .document-info { text-align: right; margin-top: 5px; }
        .document-info table { float: right; text-align: left; font-size: 12px; }
        .document-info td { padding: 1px 4px; line-height: 1.2; }
        .content { margin-top: 30px; clear: both; }
        .content table { width: 100%; border-collapse: collapse; }
        .content td { padding: 5px; vertical-align: top; }
        .content-2 { margin-top: 20px; }
        .content-2 table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            font-size: 11pt;
        }
        .content-2 table, .content-2 th, .content-2 td { border: 1px solid black; }
        .content-2 td {
            padding: 6px;
            word-break: break-word;
            overflow-wrap: break-word;
        }
        .content-2 th { background-color: #f2f2f2; padding: 6px; }
        .content-2 .col-catatan {
            width: 60%;
            max-width: 0;
            word-break: break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }
        .footer-area { margin-top: 30px; width: 100%; border-collapse: collapse; }
        .stamp-disetujui {
            display: inline-block;
            border: 2px solid #3d73e6;
            border-radius: 5px;
            padding: 2px;
            transform: rotate(-12deg);
            margin: 5px 0;
        }
        .stamp-inner {
            border: 1px solid #3d73e6;
            border-radius: 3px;
            padding: 4px 10px;
            color: #3d73e6;
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .check-icon-small {
            position: relative;
            display: inline-block;
            width: 18px; height: 18px;
            border: 2px solid #0000005f;
            border-radius: 50%;
            vertical-align: middle;
        }
        .check-icon-small::after {
            content: '';
            position: absolute;
            width: 7px; height: 3px;
            border: solid #0000005f;
            border-width: 0 0 2px 2px;
            transform: rotate(-45deg);
            top: 5px; left: 4px;
        }
        .check-icon-approved {
            position: relative;
            display: inline-block;
            width: 18px; height: 18px;
            border: 2px solid #28a745;
            border-radius: 50%;
            vertical-align: middle;
        }
        .check-icon-approved::after {
            content: '';
            position: absolute;
            width: 7px; height: 3px;
            border: solid #28a745;
            border-width: 0 0 2px 2px;
            transform: rotate(-45deg);
            top: 5px; left: 4px;
        }
    </style>
</head>
<body>
    @php $entryOffset = 0; @endphp
    @foreach ($grouped as $pageIndex => $revisisInPage)
        @php $pageNumber = $pageIndex + 1; @endphp

        {{-- Header institusi --}}
        <table>
            <tbody>
                <tr>
                    <td width="15%" class="header-logo">
                        <img src="{{ pdfSettingImagePath() }}" alt="Poliwangi Logo">
                    </td>
                    <td width="85%" class="header-title">
                        KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI <br>
                        POLITEKNIK NEGERI BANYUWANGI
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="document-info">
            <table>
                <tbody>
                    <tr><td>Kode Dokumen</td><td>:</td><td>FR-MG-013</td></tr>
                    <tr><td>Revisi</td><td>:</td><td>3</td></tr>
                    <tr><td>Halaman</td><td>:</td><td>{{ $pageNumber }}</td></tr>
                </tbody>
            </table>
        </div>

        {{-- Info mahasiswa --}}
        <div class="content">
            <h5 style="font-weight: 800; text-align: center; font-size: 11pt;">LEMBAR REVISI UJIAN MAGANG</h5>
            <table>
                <tr>
                    <td width="30%">Nama Mahasiswa</td>
                    <td width="2%">:</td>
                    <td>{{ $mahasiswa->nama_mhs ?? '-' }}</td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->nim ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->programStudi->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Lokasi Magang</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->kelompokMagang->perusahaan->nama_perusahaan ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Ujian</td>
                    <td>:</td>
                    <td>{{ $ujianMagang->tanggal_ujian ? \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Dosen Pembimbing</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->kelompokMagang->dosen->nama_dosen ?? '-' }}</td>
                </tr>
            </table>
        </div>

        {{-- Tabel revisi --}}
        <div class="content-2">
            <table>
                <thead>
                    <tr>
                        <th style="padding: 6px; text-align:center; width: 6%">No</th>
                        <th style="text-align:center; width: 15%">Halaman</th>
                        <th class="col-catatan" style="text-align:center;">Catatan Revisi</th>
                        <th style="padding: 6px; text-align:center; width: 12%">Paraf</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($revisisInPage as $index => $revisi)
                        <tr>
                            <td align="center">{{ $entryOffset + $index + 1 }}</td>
                            <td align="center">{{ $revisi->halaman }}</td>
                            <td class="col-catatan">{{ $revisi->catatan_revisi }}</td>
                            <td align="center" style="vertical-align: middle; padding: 8px;">
                                @if ($revisi->status === 'disetujui')
                                    <div class="check-icon-approved"></div>
                                @else
                                    <div class="check-icon-small"></div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; font-style:italic; color:#666;">
                                Tidak ada catatan revisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer tanda tangan --}}
        <table width="100%" class="footer-area" style="margin-top: 30px;">
            <tr>
                <td width="60%"></td>
                <td width="40%">
                    <p>
                        Banyuwangi,
                        {{ $ujianMagang->published_at ? \Carbon\Carbon::parse($ujianMagang->published_at)->locale('id')->translatedFormat('d F Y') : '-' }}<br>
                        Dosen Pembimbing / Penguji
                    </p>
                    @if ($ujianMagang->published_at)
                        <div class="stamp-disetujui">
                            <div class="stamp-inner">Disetujui</div>
                        </div>
                    @endif
                    <div style="margin-top: 40px;">
                        <p style="margin: 5px 0;">
                            {{ $mahasiswa->kelompokMagang->dosen->nama_dosen ?? '........................................' }}<br>
                            NIP. {{ $mahasiswa->kelompokMagang->dosen->nip ?? '........................' }}
                        </p>
                    </div>
                </td>
            </tr>
        </table>

        @if (!$loop->last)
            @php $entryOffset += count($revisisInPage); @endphp
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>
