<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FR-MG-005 Surat Kelayakan Berangkat Magang</title>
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
            width: 34%;
        }

        .student-info .colon {
            width: 2%;
        }

        .requirements-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .requirements-table th,
        .requirements-table td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
        }

        .requirements-table th {
            text-align: center;
            font-weight: bold;
        }

        .requirements-table .col-no {
            width: 6%;
            text-align: center;
        }

        .requirements-table .col-validasi {
            width: 28%;
        }

        .requirements-table td.check-validasi {
            text-align: center;
            vertical-align: middle;
        }

        .check-validasi img {
            width: 30px;
            height: 29px;
            display: inline-block;
        }

        .closing {
            margin-top: 18px;
        }

        .signature-block {
            text-align: left;
            width: 45%;
            float: right;
            margin-top: 36px;
        }

        .signature-name {
            margin-top: 70px;
            text-decoration: underline;
            font-weight: bold;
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
                <td>FR-MG-005</td>
            </tr>
            <tr>
                <td>Revisi</td>
                <td>:</td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </div>

    <div class="title">Surat Kelayakan Berangkat Magang</div>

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
                <td class="label">Alamat</td>
                <td class="colon">:</td>
                <td>{{ $alamat }}</td>
            </tr>
        </table>
    </div>

    <div>Telah memenuhi persyaratan untuk berangkat Magang sebagai berikut.</div>

    <table class="requirements-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Persyaratan</th>
                <th class="col-validasi">Validasi Paraf (Admin Prodi)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="col-no">1.</td>
                <td>Sudah melaksanakan heregistrasi semester 7</td>
                <td class="check-validasi">
                    @if (in_array('fr_mg_005_1', $persyaratanValidated ?? []))
                        <img src="{{ public_path('images/icons/icon-validasi.png') }}" alt="Tervalidasi">
                    @else
                        &nbsp;
                    @endif
                </td>
            </tr>
            <tr>
                <td class="col-no">2.</td>
                <td>Tidak ada nilai D dan E pada KHS semester 6 yang telah ditempuh</td>
                <td class="check-validasi">
                    @if (in_array('fr_mg_005_2', $persyaratanValidated ?? []))
                        <img src="{{ public_path('images/icons/icon-validasi.png') }}" alt="Tervalidasi">
                    @else
                        &nbsp;
                    @endif
                </td>
            </tr>
            <tr>
                <td class="col-no">3.</td>
                <td>Sudah mendapatkan tempat magang, dibuktikan dengan <i>copy</i> LoA (<i>Letter of Acceptance</i>)
                    dari instansi tempat magang</td>
                <td class="check-validasi">
                    @if (in_array('fr_mg_005_3', $persyaratanValidated ?? []))
                        <img src="{{ public_path('images/icons/icon-validasi.png') }}" alt="Tervalidasi">
                    @else
                        &nbsp;
                    @endif
                </td>
            </tr>
            <tr>
                <td class="col-no">4.</td>
                <td>Sudah mengumpulkan <i>copy</i> proposal ke prodi (opsional)</td>
                <td class="check-validasi">
                    @if (in_array('fr_mg_005_4', $persyaratanValidated ?? []))
                        <img src="{{ public_path('images/icons/icon-validasi.png') }}" alt="Tervalidasi">
                    @else
                        &nbsp;
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="closing">Demikian surat keterangan ini disampaikan untuk dipergunakan sebagaimana mestinya.</div>

    <div class="signature-block">
        <div>Banyuwangi, {{ $tanggalCetak }}</div>
        <div>Koordinator Magang</div>
        <div class="signature-name">{{ $koordinatorNama }}</div>
        <div>NIP. {{ $koordinatorNip }}</div>
    </div>
</body>

</html>
