<?php

namespace Database\Seeders;

use App\Models\WorkProgram;
use Illuminate\Database\Seeder;

class WorkProgramSeeder extends Seeder
{
    public function run(): void
    {
        WorkProgram::truncate();

        $items = [
            [
                'order_num' => 1,
                'title' => 'Memiliki Website yang Representatif',
                'description' => 'Target: Tersedia 1 Unit Website SPI yang representatif (output rutin) serta 1 Ruang/Kantor SPI.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 2,
                'title' => 'Pelaksanaan Pembangunan Zona Integritas',
                'description' => 'Target: Tersedianya 4 Laporan Capaian Pembangunan Zona Integritas.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 3,
                'title' => 'Pelaksanaan Rapat Tinjauan Manajemen Biro, Jurusan, dan UPT untuk Evaluasi Kinerja T-1 dan Rencana Kerja T+1',
                'description' => 'Target: Tersedianya 2 Dokumen Notula Rapat Rutin Tinjauan Manajemen Jurusan/Lembaga/Biro/UPT beserta laporannya.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 4,
                'title' => 'Pelaksanaan Evaluasi Semesteran dan Kinerja Triwulan',
                'description' => 'Target: Tersedianya 6 Laporan Kinerja Jurusan/Lembaga/Biro/UPT (semesteran & triwulanan) serta 4 Laporan Monev Kinerja IKU setiap triwulan.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 5,
                'title' => 'Pelaksanaan Evaluasi Tahunan Terhadap Renstra 2025–2029',
                'description' => 'Target: Tersedianya 1 Laporan Evaluasi Tahunan Renstra, 3 Laporan hasil reviu dokumen Rencana Kerja/Renstra/RIP, dan 1 Laporan Evaluasi Internal SAKIP.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 6,
                'title' => 'Pelaksanaan Survei Kepuasan Stakeholder tentang Layanan Mutu Akademik dan Non Akademik',
                'description' => 'Target: Tersedianya 2 Laporan Hasil Survei Kepuasan Stakeholder tentang layanan mutu akademik dan nonakademik.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 7,
                'title' => 'Pelaksanaan Pengawasan Non Akademik (Audit, Reviu dan Monev)',
                'description' => 'Target: Tersedianya 3 Dokumen Laporan Pengawasan Non Akademik (Audit, Reviu, dan Monev).',
                'status' => 'terencana',
            ],
            [
                'order_num' => 8,
                'title' => 'Pelaksanaan Identifikasi Peta Risiko',
                'description' => 'Target: Tersedianya 1 Dokumen Peta Risiko Unit Kerja di lingkungan ITH.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 9,
                'title' => 'Penyelesaian Tindak Lanjut Hasil Unit',
                'description' => 'Target: Pemantauan dan peningkatan persentase penyelesaian tindak lanjut rekomendasi hasil pengawasan pada unit kerja.',
                'status' => 'terencana',
            ],
            [
                'order_num' => 10,
                'title' => 'Pelaksanaan Kegiatan Rutin Sesuai Rencana Aksi',
                'description' => 'Target: Terlaksananya seluruh agenda operasional dan pengawasan rutin sesuai Rencana Aksi SPI 2026.',
                'status' => 'terencana',
            ],
        ];

        foreach ($items as $item) {
            WorkProgram::create($item);
        }
    }
}
