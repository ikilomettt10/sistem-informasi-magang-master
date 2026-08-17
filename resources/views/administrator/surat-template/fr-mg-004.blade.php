<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FR-MG-004 Formulir Pendaftaran Peserta Magang</title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            margin: 0;
            padding: 0;
            color: #000;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .header-logo {
            width: 1cm;
            padding-right: 0;
        }

        .header-logo img {
            height: 0.9cm;
            width: 0.9cm;
            display: block;
        }

        .header-title {
            font-size: 9.5pt;
            font-weight: bold;
            line-height: 1.3;
            padding-left: 22px;
        }

        .document-info {
            text-align: right;
            font-size: 11pt;
            margin-top: 2px;
        }

        .document-info table {
            float: right;
            border-collapse: collapse;
            text-align: left;
        }

        .document-info td {
            padding: 1px 0 1px 8px;
            vertical-align: top;
            white-space: nowrap;
        }

        .title {
            clear: both;
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            margin: 78px 0 18px;
            text-transform: uppercase;
        }

        .intro {
            margin-bottom: 12px;
        }

        .student-info table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .student-info td {
            padding: 2px 0;
            vertical-align: top;
        }

        .student-info .label {
            width: 38%;
        }

        .student-info .colon {
            width: 2%;
        }

        .section-title {
            margin: 8px 0 10px;
        }

        .location-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .location-table th,
        .location-table td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
        }

        .location-table th {
            text-align: center;
            font-weight: bold;
        }

        .location-table .col-no {
            width: 8%;
            text-align: center;
        }

        .location-table .col-waktu {
            width: 28%;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 36px;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
        }

        .signature-right {
            text-align: left;
            padding-left: 40px;
        }

        .signature-name {
            margin-top: 70px;
            text-decoration: underline;
            font-weight: bold;
        }

        .footnote {
            position: fixed;
            bottom: 0;
            left: 0;
            font-size: 11pt;
        }
    </style>
</head>

<body>
    <table class="header-table">
        <tr>
            <td class="header-logo">
                <img src="{{ pdfSettingImagePath() }}" alt="Logo Poliwangi">
            </td>
            <td class="header-title">
                Kementerian Pendidikan Tinggi, Sains dan Teknologi<br>
                Politeknik Negeri Banyuwangi
            </td>
        </tr>
    </table>

    <div class="document-info">
        <table>
            <tr>
                <td>Kode Dokumen</td>
                <td>:</td>
                <td>FR-MG-004</td>
            </tr>
            <tr>
                <td>Revisi</td>
                <td>:</td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </div>

    <div class="title">Formulir Pendaftaran Peserta Magang</div>

    <div class="intro">Menyatakan bahwa mahasiswa berikut ini:</div>

    <div class="student-info">
        <table>
            <tr>
                <td class="label">Nama</td>
                <td class="colon">:</td>
                <td>{{ $mahasiswa->nama_mhs }}</td>
            </tr>
            <tr>
                <td class="label">NIM</td>
                <td class="colon">:</td>
                <td>{{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td class="label">Program Studi</td>
                <td class="colon">:</td>
                <td>{{ $programStudi }}</td>
            </tr>
            <tr>
                <td class="label">Semester/Th. Akademik</td>
                <td class="colon">:</td>
                <td>{{ $semesterAkademik }}</td>
            </tr>
            <tr>
                <td class="label">Alamat di Banyuwangi</td>
                <td class="colon">:</td>
                <td>{{ $alamatBanyuwangi }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Ponsel</td>
                <td class="colon">:</td>
                <td>{{ $nomorPonsel }}</td>
            </tr>
            <tr>
                <td class="label">Alamat Asal</td>
                <td class="colon">:</td>
                <td>{{ $alamatAsal }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Ponsel Wali</td>
                <td class="colon">:</td>
                <td>{{ $nomorPonselWali }}</td>
            </tr>
            <tr>
                <td class="label">Dosen Pembimbing*</td>
                <td class="colon">:</td>
                <td>{{ $dosenPembimbing }}</td>
            </tr>
        </table>
    </div>

    <div class="section-title">Lokasi Magang yang direncanakan dan Waktu Pelaksanaan</div>

    <table class="location-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Lokasi</th>
                <th class="col-waktu">Waktu</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="col-no">1.</td>
                <td>{{ $lokasiMagang }}</td>
                <td>{{ $waktuMagang }}</td>
            </tr>
            <tr>
                <td class="col-no">2.</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>

    <table class="signature-table">
        <tr>
            <td>
                <div>Mengetahui,</div>
                <div>Koordinator Magang</div>
                <div class="signature-name">{{ $koordinatorNama }}</div>
                <div>NIP. {{ $koordinatorNip }}</div>
            </td>
            <td class="signature-right">
                <div>Banyuwangi, {{ $tanggalCetak }}</div>
                <div>Peserta Magang</div>
                <div class="signature-name">{{ $mahasiswa->nama_mhs }}</div>
                <div>NIM {{ $mahasiswa->nim }}</div>
            </td>
        </tr>
    </table>

    <div class="footnote">* Dosen Pembimbing Akademik/Magang</div>
</body>

</html>
