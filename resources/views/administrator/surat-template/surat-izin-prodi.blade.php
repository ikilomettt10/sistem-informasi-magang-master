<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar Ijin Magang</title>
    <style>
        @page {
            size: A4;
            margin: 1.8cm 2cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.35;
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
            width: 2.2cm;
        }

        .header-logo img {
            width: 1.9cm;
            height: 1.9cm;
            display: block;
        }

        .header-text {
            text-align: center;
            font-size: 11pt;
            line-height: 1.25;
        }

        .header-text .kementerian {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header-text .kampus,
        .header-text .jurusan {
            font-weight: bold;
            text-transform: uppercase;
        }

        .header-text .kampus {
            font-size: 13pt;
        }

        .header-text .meta {
            font-size: 9.5pt;
        }

        .header-line {
            border-top: 3px solid #000;
            margin-top: 6px;
            margin-bottom: 14px;
        }

        .tanggal-surat {
            text-align: right;
            margin-bottom: 10px;
        }

        .meta-surat {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .meta-surat td {
            vertical-align: top;
            padding: 1px 0;
        }

        .label-col {
            width: 2.2cm;
        }

        .colon-col {
            width: 0.4cm;
        }

        .isi {
            text-align: justify;
            margin: 10px 0;
        }

        .mahasiswa-table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 14px;
            font-size: 12pt;
            font-family: 'Times New Roman', Times, serif;
        }

        .mahasiswa-table th,
        .mahasiswa-table td {
            border: 1px solid #000;
            padding: 2px 6px;
            vertical-align: top;
            font-size: 12pt;
            font-family: 'Times New Roman', Times, serif;
            font-weight: normal;
            line-height: 1.15;
        }

        .mahasiswa-table th {
            text-align: center;
            font-weight: normal;
            text-transform: uppercase;
            padding: 4px 6px;
        }

        /* Tanpa garis pemisah antar baris mahasiswa */
        .mahasiswa-table tbody td {
            border-top: none;
            border-bottom: none;
        }

        .mahasiswa-table tbody tr:first-child td {
            border-top: 1px solid #000;
        }

        .mahasiswa-table tbody tr:last-child td {
            border-bottom: 1px solid #000;
        }

        .mahasiswa-table tbody td.tempat-magang {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        .tempat-magang-nama {
            display: block;
        }

        .tempat-magang-alamat {
            display: block;
            margin-top: 2px;
        }

        .col-no {
            width: 8%;
            text-align: center;
        }

        .col-nim {
            width: 18%;
            text-align: left;
        }

        .col-nama {
            width: 30%;
        }

        .col-tempat {
            width: 44%;
        }

        .mahasiswa-table th.col-nim {
            text-align: center;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 28px;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
            text-align: center !important;
        }
    </style>
</head>

<body>
    <table class="header-table">
        <tr>
            <td class="header-logo">
                @if (is_file($logoPath))
                    <img src="{{ $logoPath }}" alt="Logo">
                @endif
            </td>
            <td class="header-text">
                <div class="kementerian">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
                <div class="kampus">Politeknik Negeri Banyuwangi</div>
                <div class="jurusan">{{ $jurusan }}</div>
                <div class="meta">Jl. Raya Jember kilometer 13 Labanasem, Kabat, Banyuwangi, 68461</div>
                <div class="meta">Telepon / Faks : (0333) 636780</div>
                <div class="meta">E-mail : poliwangi@poliwangi.ac.id ; Laman : http://www.poliwangi.ac.id</div>
            </td>
        </tr>
    </table>
    <div class="header-line"></div>

    <div class="tanggal-surat">{{ $tanggalSurat }}</div>

    <table class="meta-surat">
        <tr>
            <td class="label-col">Nomor</td>
            <td class="colon-col">:</td>
            <td>{{ $surat->nomor_surat }}</td>
        </tr>
        <tr>
            <td class="label-col">Lampiran</td>
            <td class="colon-col">:</td>
            <td>-</td>
        </tr>
        <tr>
            <td class="label-col">Perihal</td>
            <td class="colon-col">:</td>
            <td>{{ $surat->perihal }}</td>
        </tr>
    </table>

    <div>
        Yth. Ka.AKPSI<br>
        di tempat
    </div>

    <p class="isi" style="margin-top: 14px;">
        Dengan hormat,
    </p>

    <p class="isi">
        Sehubungan dengan pelaksanaan Magang di Program Studi Sarjana Terapan
        {{ $programStudi }} {{ $jurusan }} Politeknik Negeri Banyuwangi, maka kami mengajukan
        permohonan penerbitan surat pengantar Magang selama {{ $durasiBulan }} bulan
        sejak Bulan {{ $periodeMagang }} kepada Mahasiswa {{ $semesterLabel }}.
    </p>

    <p class="isi">
        Adapun nama mahasiswa dan tempat magang, adalah sebagai berikut:
    </p>

    <table class="mahasiswa-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nim">NIM</th>
                <th class="col-nama">Nama</th>
                <th class="col-tempat">Tempat Magang</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($anggota as $index => $mahasiswa)
                <tr>
                    <td class="col-no">{{ $index + 1 }}</td>
                    <td class="col-nim">{{ $mahasiswa->nim }}</td>
                    <td class="col-nama">{{ $mahasiswa->nama_mhs }}</td>
                    @if ($index === 0)
                        <td class="tempat-magang col-tempat" rowspan="{{ max($anggota->count(), 1) }}">
                            <span class="tempat-magang-nama">
                                {{ $perusahaan?->nama_perusahaan ?? '-' }}@if ($perusahaan?->alamat),@endif
                            </span>
                            @if ($perusahaan?->alamat)
                                <span class="tempat-magang-alamat">{{ $perusahaan->alamat }}</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="isi">
        Demikian surat permohonan ini kami sampaikan. Atas perhatiannya, terima kasih.
    </p>

    <table width="100%" cellspacing="0" cellpadding="0" style="margin-top: 28px;">
        <tr>
            <td width="8%">&nbsp;</td>
            <td width="84%">
                <table class="signature-table" width="100%" cellspacing="0" cellpadding="0">
                    <tr>
                        <td width="50%" align="center" valign="top" style="text-align: center;">
                            Mengetahui,<br>
                            Ketua Jurusan
                        </td>
                        <td width="50%" align="center" valign="top" style="text-align: center;">
                            Koordinator Program Studi<br>
                            {{ $programStudi }}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%" align="center" valign="top" style="text-align: center; height: 80px;">&nbsp;</td>
                        <td width="50%" align="center" valign="top" style="text-align: center; height: 80px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td width="50%" align="center" valign="top" style="text-align: center;">
                            {{ $namaKajur }}<br>
                            {{ $jenisIdentitasKajur }} {{ $identitasKajur }}
                        </td>
                        <td width="50%" align="center" valign="top" style="text-align: center;">
                            {{ $namaKoorprodi }}<br>
                            {{ $jenisIdentitasKoorprodi }} {{ $identitasKoorprodi }}
                        </td>
                    </tr>
                </table>
            </td>
            <td width="8%">&nbsp;</td>
        </tr>
    </table>
</body>

</html>
