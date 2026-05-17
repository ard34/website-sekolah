<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::where('email', 'admin@sekolah.test')->value('id');

        $items = [
            ['Penerimaan Peserta Didik Baru Tahun Ajaran 2026', 'published', 1],
            ['Siswa SMK Negeri Contoh Raih Juara Lomba Kompetensi', 'published', 3],
            ['Kunjungan Industri ke Perusahaan Teknologi', 'published', 5],
            ['Pelatihan Kewirausahaan untuk Siswa Kelas XI', 'published', 8],
            ['Persiapan Ujian Praktik Kejuruan Semester Genap', 'draft', null],
            ['Rencana Kegiatan Projek Penguatan Profil Pelajar Pancasila', 'draft', null],
        ];

        foreach ($items as [$title, $status, $daysAgo]) {
            News::updateOrCreate(
                ['slug' => str($title)->slug()->toString()],
                [
                    'user_id' => $adminId,
                    'title' => $title,
                    'content' => $this->content($title),
                    'image' => null,
                    'status' => $status,
                    'is_published' => $status === 'published',
                    'published_at' => $status === 'published' ? now()->subDays($daysAgo) : null,
                ]
            );
        }
    }

    private function content(string $title): string
    {
        return "{$title}\n\nSMK Negeri Contoh terus menghadirkan kegiatan yang mendukung peningkatan kompetensi, karakter, dan kesiapan peserta didik menghadapi dunia kerja. Kegiatan ini menjadi bagian dari komitmen sekolah dalam membangun lingkungan belajar yang aktif dan relevan.\n\nMelalui dukungan guru, tenaga kependidikan, orang tua, serta mitra industri, sekolah berharap seluruh program dapat berjalan tertib dan memberikan manfaat nyata bagi siswa.";
    }
}
