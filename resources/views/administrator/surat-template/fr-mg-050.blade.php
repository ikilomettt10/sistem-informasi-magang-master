<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FR-MG-050 Surat Permohonan Pengunduran Diri</title>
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
            margin: 70px 0 18px;
            text-transform: uppercase;
        }

        .intro {
            margin-bottom: 12px;
            text-align: justify;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 16px;
        }

        .data-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .data-table .label {
            width: 38%;
        }

        .data-table .colon {
            width: 12px;
        }

        .alasan-box {
            border: 1px solid #000;
            min-height: 90px;
            padding: 8px 10px;
            margin: 8px 0 18px;
            text-align: justify;
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-all;
            max-width: 100%;
            box-sizing: border-box;
            overflow: hidden;
        }

        .closing {
            margin: 14px 0 28px;
            text-align: justify;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 0 12px;
        }

        .signature-space {
            height: 70px;
        }

        .signature-name {
            font-weight: bold;
            margin-top: 4px;
        }
    </style>
</head>

<body>
    <table class="header-table">
        <tr>
            <td class="header-logo" style="width:1cm;">
                @php $logo = $logoPath ?? pdfSettingImagePath(); @endphp
                @if ($logo && is_file($logo))
                    <img src="{{ $logo }}" alt="Logo">
                @endif
            </td>
            <td class="header-title">
                KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI<br>
                POLITEKNIK NEGERI BANYUWANGI
            </td>
        </tr>
    </table>

    <div class="document-info">
        <table>
            <tr>
                <td>Kode Dokumen</td>
                <td>:</td>
                <td>FR-MG-050</td>
            </tr>
            <tr>
                <td>Revisi</td>
                <td>:</td>
                <td>00</td>
            </tr>
        </table>
    </div>

    <div class="title">Surat Permohonan Pengunduran Diri</div>

    <div class="intro">
        Saya yang bertanda tangan di bawah ini mengajukan permohonan pengunduran diri dari kelompok Magang
        dengan data sebagai berikut.
    </div>

    <table class="data-table">
        <tr>
            <td class="label">Nama Mahasiswa</td>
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
            <td class="label">Kelompok</td>
            <td class="colon">:</td>
            <td>{{ $nomorKelompok }}</td>
        </tr>
        <tr>
            <td class="label">Perusahaan / Instansi</td>
            <td class="colon">:</td>
            <td>{{ $namaPerusahaan }}</td>
        </tr>
    </table>

    <div><strong>Alasan pengunduran diri:</strong></div>
    <div class="alasan-box">{{ wordwrap((string) $alasan, 70, "\n", true) }}</div>

    <div class="closing">
        Demikian surat permohonan ini saya buat dengan sebenar-benarnya. Saya berkomitmen menaati ketentuan Magang
        Kerja Industri yang berlaku di Politeknik Negeri Banyuwangi.
    </div>

    <div style="text-align:right; margin-bottom: 24px;">Banyuwangi, {{ $tanggalCetak }}</div>

    <table class="signature-table">
        <tr>
            <td>
                {{ $ttdKiriJabatan }}
                <div class="signature-space">&nbsp;</div>
                <div class="signature-name">{{ $ttdKiriNama }}</div>
                <div>{{ $ttdKiriIdentitas }}</div>
            </td>
            <td>
                Mahasiswa
                <div class="signature-space">&nbsp;</div>
                <div class="signature-name">{{ $mahasiswa->nama_mhs }}</div>
                <div>NIM. {{ $mahasiswa->nim }}</div>
            </td>
        </tr>
    </table>
</body>

</html>
