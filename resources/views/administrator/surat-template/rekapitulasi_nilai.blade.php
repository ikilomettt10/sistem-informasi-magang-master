<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rekapitulasi Nilai Ujian Magang</title>
    <style>
        @media print {
            @page {
                size: A4;
            }

            body {
                margin: 0 2cm !important;
                padding: 0;
                font-size: 11pt;
            }

            .no-print {
                display: none;
            }

            .page-break {
                page-break-after: always;
            }
        }

        .page-break {
            page-break-after: always;
        }

        body {
            font-family: 'Times New Roman', Times, serif, ;
            margin: 0 2cm;
            padding: 0;
            overflow-x: hidden;
            /* Menghindari scrollbar horizontal */
        }

        .header-logo img {
            height: 1cm;
            width: 1cm;
        }

        .header-title {
            font-size: 10px;
            text-align: left;
            font-weight: bold;
        }

        .header-title strong {
            display: block;
            margin-bottom: 5px;
        }

        .header-title span {
            font-size: 14px;
        }

        .document-info {
            text-align: right;
            margin-top: 5px;
        }

        .document-info table {
            float: right;
            text-align: left;
            font-size: 12px;
            /* Ubah sesuai kebutuhan */
        }

        .document-info td {
            padding: 1px 4px;
            /* Lebih rapat */
            line-height: 1.2;
        }

        .content {
            margin-top: 30px;
        }


        .content table {
            width: 100%;
            border-collapse: collapse;
        }

        .content td {
            padding: 5px;
            vertical-align: top;
        }

        .content th {
            background-color: #f2f2f2;
        }

        .content-2 {
            margin-top: 30px;
        }

        .content-2 table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .content-2 table,
        .content-2 th,
        .content-2 td {
            border: 1px solid black;
        }

        /* .content-2 tbody td {
            font-size: 12px;
        } */

        .content-2 td {
            padding: 5px;
        }

        .criteria-container {
            /* display: flex;
            justify-content: space-between; */
            margin-top: 20px;
        }

        .criteria-left {
            width: 55%;
        }

        .criteria-right {
            width: 45%;
        }

        .tag-name {
            margin: 100px 0 0 0;
        }

        @media (max-width: 600px) {
            body {
                font-size: 0.8em;
                margin: 0 1cm;
                padding: 0;
            }

            .header-logo img {
                height: 0.5cm;
                width: 0.5cm;
            }

            .content {
                margin-top: 40px;
            }

            .header-title {
                font-size: 5px;
            }

            .document-info table {
                font-size: 6px;
            }

            table,
            .content,
            .content-2,
            .criteria-container {
                font-size: 0.8em;
                /* Mengurangi ukuran font di tabel */
            }

            .tag-name {
                margin: 50px 0 0 0;
            }
        }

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

        .qr-verifikasi {
            position: fixed;
            bottom: 0;
            right: 0;
            text-align: center;
            width: 90px;
        }

        .qr-verifikasi img,
        .qr-verifikasi svg {
            width: 80px;
            height: 80px;
            display: block;
            margin: 0 auto;
        }
        .qr-verifikasi p {
            font-size: 7px;
            margin: 2px 0 0;
            color: #666;
            font-family: Arial, sans-serif;
            line-height: 1.2;
        }

        .check-icon-small {
            position: relative;
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid #0000005f;
            border-radius: 50%;
            vertical-align: middle;
        }

        .check-icon-small::after {
            content: '';
            position: absolute;
            width: 7px;
            height: 3px;
            border: solid #0000005f;
            border-width: 0 0 2px 2px;
            transform: rotate(-45deg);
            top: 5px;
            left: 4px;
        }
    </style>
</head>

<body>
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
                <tr>
                    <td>Kode Dokumen</td>
                    <td>:</td>
                    <td>FR-MG-016</td>
                </tr>
                <tr>
                    <td>Revisi</td>
                    <td>:</td>
                    <td>-</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="content">
        <div class="title">
            <h5 style="font-weight: 800; text-align: center; font-size: 11pt;">REKAPITULASI NILAI UJIAN MAGANG
            </h5>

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
                    <td>Dosen Pembimbing</td>
                    <td>:</td>
                    <td>{{ $dosenPembimbing->nama_dosen ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Lokasi Magang</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->kelompokMagang->perusahaan->nama_perusahaan ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Ujian</td>
                    <td>:</td>
                    <td>{{ $ujian && $ujian->tanggal_ujian ? \Carbon\Carbon::parse($ujian->tanggal_ujian)->locale('id')->translatedFormat('d F Y') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td>Judul Laporan</td>
                    <td>:</td>
                    <td>{{ $magang->judul_laporan_magang ?? '-' }}</td>
                </tr>
            </table>

        </div>
    </div>

    <div class="content-2">
        <table>
            <thead>
                <tr>
                    <th style="padding: 3px">No</th>
                    <th>Penilai</th>
                    <th>Nilai</th>
                    <th>Nilai Tertimbang</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center">1</td>
                    <td>Pembimbing Lapangan</td>
                    <td align="center">{{ rtrim(rtrim(number_format($rataPembLap, 2, '.', ''), '0'), '.') }}</td>
                    <td align="center">
                        {{ $bobotPembLap }} % x {{ rtrim(rtrim(number_format($rataPembLap, 2, '.', ''), '0'), '.') }}
                        = {{ $nilaiTertimbangPembLap }}
                    </td>
                </tr>
                <tr>
                    <td align="center">2</td>
                    <td>Dosen Pembimbing</td>
                    <td align="center">{{ rtrim(rtrim(number_format($rataDosen, 2, '.', ''), '0'), '.') }}</td>
                    <td align="center">
                        {{ $bobotBimbingan }} % x {{ rtrim(rtrim(number_format($rataDosen, 2, '.', ''), '0'), '.') }}
                        = {{ $nilaiTertimbangDosen }}
                    </td>
                </tr>
                <tr>
                    <td align="center">3</td>
                    <td>Dosen Penguji</td>
                    <td align="center">{{ rtrim(rtrim(number_format($rataUjian, 2, '.', ''), '0'), '.') }}</td>
                    <td align="center">
                        {{ $bobotUjian }} % x {{ rtrim(rtrim(number_format($rataUjian, 2, '.', ''), '0'), '.') }} =
                        {{ $nilaiTertimbangUjian }}
                    </td>
                </tr>

                <tr>
                    <td colspan="3" align="center"><strong>Jumlah</strong></td>
                    <td align="center">{{ $totalNilai }}</td>
                </tr>
                <tr>
                    <td colspan="3" align="center"><strong>Huruf Mutu</strong></td>
                    <td align="center">{{ $hurufMutu }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <table width="100%" class="criteria-container">
        <tr>
            <td class="criteria-left">
                <p>Mengetahui, <br>
                    Koordinator Magang</p>

                @if (!empty($rekapitulasi) && $rekapitulasi->approved_by_koormagang)
                <div class="stamp-disetujui">
                    <div class="stamp-inner">
                        Disetujui
                    </div>
                </div>
                @else
                <br>
                @endif

                <div class="footer-signature">
                    <p style="margin: 5px 0;">
                        {{ $koordinatorMagang->userable->nama_dosen ?? '........................................' }}
                        <br>
                        NIP. {{ $koordinatorMagang->userable->nip ?? '........................' }}
                    </p>
                </div>
            </td>
            <td class="criteria-right">
                <p>Banyuwangi, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                    Dosen Pembimbing Magang</p>

                @if (!empty($rekapitulasi) && $rekapitulasi->approved_by_dospem)
                <div class="stamp-disetujui">
                    <div class="stamp-inner">
                        Disetujui
                    </div>
                </div>
                @else
                <br>
                @endif

                <div class="footer-signature">
                    <p style="margin: 5px 0;">
                        {{ $dosenPembimbing->nama_dosen ?? '........................................' }}
                        <br>
                        NIP. {{ $dosenPembimbing->nip ?? '........................' }}
                    </p>
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="2" style="text-align: center; padding-top: 40px;">
                <p>Mengetahui,<br>
                    Koordinator Program Studi</p>

                @if (!empty($rekapitulasi) && $rekapitulasi->approved_by_koorprodi)
                <div class="stamp-disetujui">
                    <div class="stamp-inner">
                        Disetujui
                    </div>
                </div>
                @else
                <br>
                @endif

                <br>

                <div class="footer-signature">
                    <p style="margin: 5px 0;">
                        {{ $koordinatorProdi->userable->nama_dosen ?? '........................................' }}
                        <br>
                        NIP. {{ $koordinatorProdi->userable->nip ?? '........................' }}
                    </p>
                </div>
            </td>
        </tr>
    </table>

    @if (!empty($qrCodePath) && file_exists($qrCodePath))
    <div class="qr-verifikasi">
        <img src="{{ $qrCodePath }}" alt="QR Verifikasi">
        <p>Scan untuk<br>verifikasi</p>
    </div>
    @endif

</body>

</html>
