<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::where('email', 'admin@sekolah.test')->value('id');

        $items = [
            ['Jadwal Upacara Hari Senin', 'published', 1],
            ['Informasi Pembagian Rapor Semester', 'published', 4],
            ['Pengambilan Kartu Ujian', 'published', 7],
            ['Rapat Orang Tua Siswa Kelas X', 'draft', null],
            ['Agenda Kerja Bakti Lingkungan Sekolah', 'draft', null],
        ];

        foreach ($items as [$title, $status, $daysAgo]) {
            Announcement::updateOrCreate(
                ['slug' => str($title)->slug()->toString()],
                [
                    'user_id' => $adminId,
                    'title' => $title,
                    'content' => $this->content($title),
                    'attachment' => null,
                    'status' => $status,
                    'is_published' => $status === 'published',
                    'published_at' => $status === 'published' ? now()->subDays($daysAgo) : null,
                ]
            );
        }
    }

    private function content(string $title): string
    {
        return "{$title}\n\nDiberitahukan kepada seluruh warga sekolah agar memperhatikan informasi ini dengan baik. Detail pelaksanaan akan disampaikan melalui wali kelas dan papan informasi sekolah.\n\nAtas perhatian dan kerja sama seluruh pihak, kami ucapkan terima kasih.";
    }
}
