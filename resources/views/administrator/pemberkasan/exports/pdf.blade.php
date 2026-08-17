<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pemberkasan Magang</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 18px 0 8px; }
        .meta { color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #ccc; padding: 4px 6px; vertical-align: top; }
        th { background: #1F4E3D; color: #fff; font-weight: bold; }
        .center { text-align: center; }
        .rekap th { width: 60%; }
        .rekap td { text-align: center; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <h1>Export Pemberkasan Magang</h1>
    <div class="meta">
        Periode aktif: {{ $periodeLabel }} · Digenerate: {{ $generatedAt }}
    </div>

    <h2>1. Pemberkasan Mahasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Kelas</th>
                <th>Telp</th>
                <th>Email</th>
                <th>Jurusan</th>
                <th>Prodi</th>
                <th>Peran</th>
                <th>Perusahaan</th>
                <th>T1</th>
                <th>T2</th>
                <th>Akhir</th>
                <th>Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswaRows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['nim'] }}</td>
                    <td>{{ $row['kelas'] }}</td>
                    <td>{{ $row['telp'] }}</td>
                    <td>{{ $row['email'] }}</td>
                    <td>{{ $row['jurusan'] }}</td>
                    <td>{{ $row['prodi'] }}</td>
                    <td>{{ $row['peran'] }}</td>
                    <td>{{ $row['perusahaan'] }}</td>
                    <td class="center">{{ $row['tahap_1'] ? '☑' : '☐' }}</td>
                    <td class="center">{{ $row['tahap_2'] ? '☑' : '☐' }}</td>
                    <td class="center">{{ $row['pemberkasan_akhir'] ? '☑' : '☐' }}</td>
                    <td class="center">{{ $row['selesai_magang'] ? '☑' : '☐' }}</td>
                </tr>
            @empty
                <tr><td colspan="14" class="center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>
    <h2>2. Dosen Pembimbing</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dosen</th>
                <th>Jenis Nomor</th>
                <th>Nomor</th>
                <th>Jumlah Mahasiswa</th>
                <th>Perusahaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dosenRows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $row['nama_dosen'] }}</td>
                    <td>{{ $row['jenis_nomor'] }}</td>
                    <td>{{ $row['nomor'] }}</td>
                    <td class="center">{{ $row['jumlah_mahasiswa'] }}</td>
                    <td>{{ $row['perusahaan'] }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>
    <h2>3. Rekapitulasi Magang</h2>
    <table class="rekap">
        <thead>
            <tr>
                <th>INDIKATOR</th>
                <th>NILAI</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Total Pengajuan</td><td>{{ $rekap['total_pengajuan'] }}</td></tr>
            <tr><td>Total Kelompok Aktif</td><td>{{ $rekap['total_kelompok_aktif'] }}</td></tr>
            <tr><td>Total Mahasiswa</td><td>{{ $rekap['total_mahasiswa'] }}</td></tr>
            <tr><td>Total Dosen Aktif</td><td>{{ $rekap['total_dosen_aktif'] }}</td></tr>
            <tr><td>Total Distribusi Dosen</td><td>{{ $rekap['total_distribusi_dosen'] }}</td></tr>
            <tr><td>Kelompok Belum Ada Dosen</td><td>{{ $rekap['kelompok_belum_dosen'] }}</td></tr>
            <tr><td>Kelompok Sudah Ada Dosen</td><td>{{ $rekap['kelompok_sudah_dosen'] }}</td></tr>
            <tr><td>SK Belum Terbit</td><td>{{ $rekap['sk_belum_terbit'] }}</td></tr>
            <tr><td>SK Sudah Terbit</td><td>{{ $rekap['sk_sudah_terbit'] }}</td></tr>
            <tr><td>Terakhir Diperbarui</td><td>{{ $rekap['terakhir_diperbarui'] }}</td></tr>
        </tbody>
    </table>
</body>
</html>
