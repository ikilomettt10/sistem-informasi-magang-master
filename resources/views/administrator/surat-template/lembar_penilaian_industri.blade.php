<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lembar Penilaian Pembimbing Lapangan</title>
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
                    <td>FR-MG-009</td>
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
            <h5 style="font-weight: 800; text-align: center; font-size: 11pt;">LEMBAR PENILAIAN PEMBIMBING LAPANGAN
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
                    <th>Aktivitas yang dinilai</th>
                    <th style="padding: 5px">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kriteria as $index => $k)
                    @php $nilaiAda = $existingNilai->get($k->id); @endphp
                    <tr>
                        <td align="center">{{ $index + 1 }}</td>
                        <td>{{ $k->nama_kriteria }}</td>
                        <td align="center" style="vertical-align: middle; padding: 8px;">
                            {{ $nilaiAda ? $nilaiAda->nilai : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Belum ada kriteria penilaian lapangan.
                        </td>
                    </tr>
                @endforelse
                <tr>
                    <td colspan="2" align="center"><strong>JUMLAH</strong></td>
                    <td align="center">{{ $totalNilai }}</td>
                </tr>
                <tr>
                    <td colspan="2" align="center"><strong>Rata-Rata</strong></td>
                    <td align="center">{{ $rataRata }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <table width="100%" class="criteria-container">
        <td class="criteria-left">
            <p style="font-weight: 800;margin: 0"><i>Kriteria Penilaian:</i></p>
            <table>
                <tr>
                    <td>81 - 100</td>
                    <td>: Huruf Mutu (A)</td>
                </tr>
                <tr>
                    <td>71 - 80</td>
                    <td>: Huruf Mutu (AB)</td>
                </tr>
                <tr>
                    <td>67 - 70</td>
                    <td>: Huruf Mutu (B)</td>
                </tr>
                <tr>
                    <td>61 - 66</td>
                    <td>: Huruf Mutu (BC)</td>
                </tr>
                <tr>
                    <td>56 - 60</td>
                    <td>: Huruf Mutu (C)</td>
                </tr>
                <tr>
                    <td>41 - 55</td>
                    <td>: Huruf Mutu (D)</td>
                </tr>
                <tr>
                    <td>0 - 40</td>
                    <td>: Huruf Mutu (E)</td>
                </tr>
            </table>
        </td>
        <td class="criteria-right">
            <p>Banyuwangi, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                Pembimbing Lapangan</p>
            
            <div class="stamp-disetujui">
                <div class="stamp-inner">
                    Disetujui
                </div>
            </div>

            <div class="footer-signature">
                <p style="margin: 5px 0;">
                    {{ $pembimbingLapang->nama_pl ?? '........................................' }}
                    <br>
                    NIK. {{ $pembimbingLapang->nik ?? '........................' }}
                </p>
            </div>
        </td>
    </table>

</body>

</html>
