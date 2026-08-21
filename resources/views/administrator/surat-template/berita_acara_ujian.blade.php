<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Ujian Magang</title>
    <style>
        @media print {
            @page { size: A4; }
            body { margin: 0 2cm !important; padding: 0; font-size: 11pt; }
        }
        body { font-family: 'Times New Roman', Times, serif; margin: 0 2cm; padding: 0; }
        .header-logo img { height: 1cm; width: 1cm; }
        .header-title { font-size: 10px; text-align: left; font-weight: bold; }
        .document-info { text-align: right; margin-top: 5px; }
        .document-info table { float: right; text-align: left; font-size: 12px; }
        .document-info td { padding: 1px 4px; line-height: 1.2; }
        .content { margin-top: 30px; }
        .content table { width: 100%; border-collapse: collapse; }
        .content td { padding: 5px; vertical-align: top; }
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
                <tr><td>Kode Dokumen</td><td>:</td><td>FR-MG-012</td></tr>
                <tr><td>Revisi</td><td>:</td><td>3</td></tr>
            </tbody>
        </table>
    </div>

    <div class="content">
        <h5 style="font-weight: 800; text-align: center; font-size: 11pt;">BERITA ACARA UJIAN MAGANG</h5>

        <table>
            <tr>
                <td colspan="3">
    Pada hari <span style="font-weight: 500;">{{ $ujianMagang->tanggal_ujian ? \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->locale('id')->translatedFormat('l') : '….' }}</span>, 
    tanggal <span style="font-weight: 500;">{{ $ujianMagang->tanggal_ujian ? \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->locale('id')->translatedFormat('d F Y') : '-' }}</span> 
    jam <span style="font-weight: 500;">{{ $ujianMagang->tanggal_ujian ? \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->format('H:i') : '….' }}</span> 
    bertempat di <span style="font-weight: 500;">{{ $ujianMagang->tempat_ujian ?? '-' }}</span> telah dilaksanakan ujian magang, mahasiswa berikut.
</td>
            </tr>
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
            <!-- <tr>
                <td>Tanggal Ujian</td>
                <td>:</td>
                <td>{{ $ujianMagang->tanggal_ujian ? \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
            </tr> -->
            <tr>
                <td>Judul Laporan</td>
                <td>:</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: justify; font-weight: 500; padding-left: 10px;">
                    {{ $ujianMagang->magang->judul_laporan_magang ?? '-' }}
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: justify;">
                    Dan yang bersangkutan telah dinyatakan
                    <strong>
                        @if ($ujianMagang->hasil_ujian === 'lulus')
                            LULUS / <s>TIDAK LULUS</s>
                        @else
                            <s>LULUS</s> / TIDAK LULUS
                        @endif
                    </strong>
                    dalam ujian magang yang telah dilaksanakan.
                    Demikian berita acara ini dibuat dengan sebenar-benarnya.
                </td>
            </tr>
        </table>
    </div>

    <table width="100%" style="margin-top: 40px; border-collapse: collapse;">
        <tr>
            <td width="50%"></td>
            <td width="50%">
                <p>
                    Banyuwangi,
                    {{ $ujianMagang->published_at ? \Carbon\Carbon::parse($ujianMagang->published_at)->locale('id')->translatedFormat('d F Y') : '-' }}<br>
                    Dosen Pembimbing / Penguji
                </p>
                <div class="stamp-disetujui">
                    <div class="stamp-inner">Disetujui</div>
                </div>
                <div style="margin-top: 20px;">
                    <p style="margin: 5px 0;">
                        {{ $mahasiswa->kelompokMagang->dosen->nama_dosen ?? '........................................' }}<br>
                        NIP. {{ $mahasiswa->kelompokMagang->dosen->nip ?? '........................' }}
                    </p>
                </div>
            </td>
        </tr>
    </table>

    <div style="page-break-before: always;"></div>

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
                <tr><td>Kode Dokumen</td><td>:</td><td>FR-MG-017</td></tr>
                <tr><td>Revisi</td><td>:</td><td></td></tr>
            </tbody>
        </table>
    </div>

    <div class="content">
        <h5 style="font-weight: bold; text-align: center; font-size: 11pt;">SURAT PERNYATAAN</h5>

        <div style="margin-top: 20px;">
            <p style="margin: 0;">Yang bertanda tangan di bawah ini</p>
            <table style="width: 100%; margin-top: 5px;">
                <tr>
                    <td width="30%">Nama</td>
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
                    <td>Judul Laporan</td>
                    <td>:</td>
                    <td>{{ $ujianMagang->magang->judul_laporan_magang ?? '-' }}</td>
                </tr>
            </table>
            
            <p style="text-align: justify; margin-top: 20px; line-height: 1.5;">
                Pada hari <span style="font-weight: 500;">{{ $ujianMagang->tanggal_ujian ? \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->locale('id')->translatedFormat('l') : '....' }}</span> tanggal <span style="font-weight: 500;">{{ $ujianMagang->tanggal_ujian ? \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->locale('id')->translatedFormat('d F Y') : '....' }}</span> telah selesai diuji oleh penguji dan menyatakan dengan sebenarnya bahwa saya sanggup menyelesaikan revisi/perbaikan laporan paling lambat tanggal 2 (dua) minggu terhitung mulai jadwal ujian magang, dan menyerahkan laporan yang telah dijilid rapi sebanyak yang dibutuhkan paling lambat 1 (satu) minggu terhitung setelah revisi.
            </p>

            <p style="text-align: justify; margin-top: 15px; line-height: 1.5;">
                Apabila sampai batas waktu yang telah disepakati belum dapat menyerahkan laporan tersebut, saya sanggup menerima sanksi berupa ujian ulang sesuai peraturan yang berlaku di Politeknik Negeri Banyuwangi.
            </p>

            <p style="text-align: justify; margin-top: 15px; line-height: 1.5;">
                Demikian pernyataan ini saya buat dengan sebenarnya dan penuh tanggung jawab.
            </p>
        </div>

        <table width="100%" style="margin-top: 30px; border-collapse: collapse;">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    <p style="margin-top: 0;">
                        Mengetahui,<br>
                        Dosen Pembimbing Magang
                    </p>
                    <div class="stamp-disetujui" style="margin-top: 10px;">
                        <div class="stamp-inner">Disetujui</div>
                    </div>
                    <div style="margin-top: 20px;">
                        <p style="margin: 5px 0;">
                            {{ $mahasiswa->kelompokMagang->dosen->nama_dosen ?? '........................................' }}<br>
                            NIP. {{ $mahasiswa->kelompokMagang->dosen->nip ?? '........................' }}
                        </p>
                    </div>
                </td>
                <td width="50%" style="vertical-align: top; padding-left: 40px;">
                    <p style="margin-top: 0;">
                        Banyuwangi, {{ $ujianMagang->published_at ? \Carbon\Carbon::parse($ujianMagang->published_at)->locale('id')->translatedFormat('d F Y') : '-' }}<br>
                        Yang membuat pernyataan
                    </p>
                    <br><br>
                    <div style="margin-top: 20px;">
                        <p style="margin: 5px 0;">
                            {{ $mahasiswa->nama_mhs ?? '........................................' }}<br>
                            NIM. {{ $mahasiswa->nim ?? '........................' }}
                        </p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
