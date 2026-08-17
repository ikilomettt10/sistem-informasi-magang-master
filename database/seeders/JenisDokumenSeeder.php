<?php

namespace Database\Seeders;

use App\Models\JenisDokumen;
use Illuminate\Database\Seeder;

class JenisDokumenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'FR-MG-003 SURAT KETERANGAN PERSYARATAN PENDAFTARAN MAGANG',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_1',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-004 FORMULIR PENDAFTARAN PESERTA MAGANG',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_1',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'Proposal Magang',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_1',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-005 SURAT KELAYAKAN BERANGKAT MAGANG',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_2',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'Surat Pengantar Ijin Magang dari Akademik',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_2',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'Surat Balasan Diterima Magang / LOA',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_2',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'Surat Balasan Diterima dari Akademik',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_2',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'Bukti Heregistrasi',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_2',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'KHS Semester 6',
                'jenis' => 'pendaftaran',
                'tahap' => 'tahap_2',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'Sertifikat Pendukung',
                'jenis' => 'pemberkasan',
                'tahap' => 'tahap_1',
                'tipe_dokumen' => 'image',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-PRS-006 Kartu Kendali Bimbingan Magang',
                'jenis' => 'pemberkasan',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-009 Lembar Penilaian Pembimbing Lapangan',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-010 Lembar Kerja Harian Magang',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-011 Formulir Permohonan Ujian Magang',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-012 Berita Acara Ujian Magang',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-013 Lembar Revisi Ujian Magang',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-014 Lembar Penilaian Dosen Pembimbing',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-015 Lembar Penilaian Dosen Penguji',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-016 Rekapitulasi Nilai Ujian Magang',
                'jenis' => 'ujian',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-017 Surat Pernyataan',
                'jenis' => 'pemberkasan',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'FR-MG-018 Pakta Integritas Mahasiswa Peserta Magang',
                'jenis' => 'pemberkasan',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'pdf',
                'max_ukuran' => 300,
            ],
            [
                'nama' => 'Laporan Magang',
                'jenis' => 'pemberkasan',
                'tahap' => 'akhir',
                'tipe_dokumen' => 'link',
                'max_ukuran' => 300,
            ],
        ];

        foreach ($data as $item) {
            JenisDokumen::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
