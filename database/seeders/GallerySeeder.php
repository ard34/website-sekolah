<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['Upacara Bendera', 'Kegiatan upacara bendera rutin di halaman sekolah.', 'published', 2],
            ['Praktik Laboratorium Komputer', 'Siswa melaksanakan praktik pembelajaran berbasis proyek.', 'published', 5],
            ['Kunjungan Industri', 'Kegiatan pembelajaran langsung bersama mitra industri.', 'published', 9],
            ['Pentas Seni Sekolah', 'Penampilan kreativitas siswa dalam kegiatan seni.', 'published', 14],
            ['Lomba Kompetensi Siswa', 'Partisipasi siswa dalam lomba kompetensi tingkat kota.', 'published', 18],
            ['Kerja Bakti Lingkungan', 'Warga sekolah menjaga kebersihan lingkungan bersama.', 'published', 21],
            ['Rapat Koordinasi Guru', 'Dokumentasi kegiatan koordinasi internal guru.', 'draft', 25],
            ['Persiapan Expo Sekolah', 'Dokumentasi persiapan kegiatan expo program keahlian.', 'draft', 30],
        ];

        foreach ($items as $index => [$title, $description, $status, $daysAgo]) {
            $path = $this->placeholderPath($title, $index);

            Gallery::updateOrCreate(
                ['title' => $title],
                [
                    'image' => $path,
                    'description' => $description,
                    'event_date' => now()->subDays($daysAgo)->toDateString(),
                    'status' => $status,
                    'is_published' => $status === 'published',
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    private function placeholderPath(string $title, int $index): string
    {
        $slug = str($title)->slug()->toString();
        $path = "demo/galleries/{$slug}.svg";
        $colors = ['#0f172a', '#1e3a8a', '#14532d', '#7c2d12', '#3f3f46', '#164e63', '#581c87', '#7f1d1d'];
        $color = $colors[$index % count($colors)];

        Storage::disk('public')->put($path, <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800">
  <rect width="1200" height="800" fill="{$color}"/>
  <rect x="70" y="70" width="1060" height="660" rx="28" fill="rgba(255,255,255,0.10)" stroke="rgba(255,255,255,0.24)" stroke-width="3"/>
  <text x="600" y="375" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="58" font-weight="700">SMK Negeri Contoh</text>
  <text x="600" y="455" text-anchor="middle" fill="rgba(255,255,255,0.86)" font-family="Arial, sans-serif" font-size="36">{$title}</text>
</svg>
SVG);

        return $path;
    }
}
