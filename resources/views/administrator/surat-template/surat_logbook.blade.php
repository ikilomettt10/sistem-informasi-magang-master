<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lembar Kerja Harian</title>
    {{-- <title>Lembar Penilaian {{ $judul ?? '-' }}</title> --}}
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
            clear: both;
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
            table-layout: fixed;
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
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .content-2 .col-uraian {
            width: 60%;
            max-width: 0;
            word-break: break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }

        .criteria-container {
            /* display: flex;
            justify-content: space-between; */
            margin-top: 20px;
        }

        .criteria-left {
            width: 60%;
        }

        .criteria-right {
            width: 40%;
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
    @foreach ($grouped as $periodKey => $logbooksInPeriod)
        @php $pageNumber = $loop->iteration; @endphp
        <table>
            <tbody>
                <tr>
                    <td width="15%" class="header-logo">
                        <img src="{{ pdfSettingImagePath() }}"
                            alt="Poliwangi Logo">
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
                        <td>FR-MG-010</td>
                    </tr>
                    <tr>
                        <td>Revisi</td>
                        <td>:</td>
                        <td>3</td>
                    </tr>
                    <tr>
                        <td>Halaman</td>
                        <td>:</td>
                        <td>{{ $pageNumber }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="content">
            <div class="title">
                <h5 style="font-weight: 800; text-align: center; font-size: 11pt;">LEMBAR KERJA HARIAN MAGANG</h5>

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
                        <td>Lokasi Magang</td>
                        <td>:</td>
                        <td>{{ $mahasiswa->kelompokMagang->perusahaan->nama_perusahaan ?? '-' }}</td>
                    </tr>
                    {{-- <tr>
                        <td>Dosen Pembimbing</td>
                        <td>:</td>
                        <td>{{ $mahasiswa->kelompokMagang->dosen->nama_dosen ?? '-' }}</td>
                    </tr> --}}
                    {{-- <tr>
                        <td>Pembimbing Lapangan</td>
                        <td>:</td>
                        <td>{{ $mahasiswa->kelompokMagang->perusahaan->pembimbingLapang->nama_pl ?? '-' }}</td>
                    </tr> --}}

                </table>

            </div>
        </div>

        <div class="content-2">
            <table>
                <thead>
                    <tr>
                        <th style="padding: 3px; width: 5%">No</th>
                        <th style="width: 18%">Tanggal</th>
                        <th class="col-uraian">Uraian Pekerjaan</th>
                        <th style="padding: 3px; width: 12%">Paraf</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logbooksInPeriod as $index => $logbook)
                        <tr>
                            <td align="center">{{ $index + 1 }}</td>
                            {{-- <td>{{ \Carbon\Carbon::parse($logbook->tanggal)->locale('id')->translatedFormat('l, d M Y') }} --}}
                            <td>
                                {{ \Carbon\Carbon::parse($logbook->tanggal)->locale('id')->translatedFormat('l,') }} <br>
                                {{ \Carbon\Carbon::parse($logbook->tanggal)->locale('id')->translatedFormat('d/m/Y') }}
                            </td>
                            </td>
                            <td class="col-uraian" align="left">{!! nl2br(e($logbook->kegiatan)) !!}</td>
                            <td align="center" style="vertical-align: middle; padding: 8px;">
                                @if (strtolower($logbook->status_validasi) === 'disetujui')
                                    <div class="check-icon-small"></div>
                                @else
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <table width="100%" class="criteria-container">
            <td class="criteria-left">

            </td>
            <td class="criteria-right">
                <p>Banyuwangi, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                    Pembimbing Lapangan</p>
                @if ($logbooksInPeriod->every(fn($logbook) => strtolower($logbook->status_validasi) === 'disetujui'))
                    <div class="stamp-disetujui">
                        <div class="stamp-inner">
                            Disetujui
                        </div>
                    </div>
                @endif

                <div class="footer-signature">
                    <p style="margin: 5px 0;">
                        {{ $mahasiswa->kelompokMagang->perusahaan->pembimbingLapang->nama_pl ?? '........................................' }}<br>
                        NIK.
                        {{ $mahasiswa->kelompokMagang->perusahaan->pembimbingLapang->nik ?? '........................' }}
                    </p>
                </div>
            </td>
        </table>

        @if (!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>

</html>
