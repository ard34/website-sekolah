<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profile = SchoolProfile::firstOrNew();

        $profile->fill([
            'school_name' => 'SMK Negeri Contoh',
            'name' => 'SMK Negeri Contoh',
            'npsn' => '12345678',
            'address' => 'Jl. Pendidikan No. 1, Kota Contoh',
            'email' => 'info@smknegericontoh.sch.id',
            'phone' => '021-123456',
            'headmaster_name' => 'Drs. Ahmad Hidayat',
            'headmaster_message' => 'Selamat datang di website SMK Negeri Contoh. Kami berkomitmen menghadirkan pendidikan vokasi yang disiplin, adaptif, dan relevan dengan kebutuhan dunia kerja serta perkembangan teknologi.',
            'history' => "SMK Negeri Contoh berdiri sebagai lembaga pendidikan kejuruan yang berfokus pada pengembangan keterampilan, karakter, dan budaya belajar yang produktif.\n\nSejak awal berdiri, sekolah ini terus memperkuat kerja sama dengan dunia industri, memperbarui fasilitas pembelajaran, dan membangun lingkungan sekolah yang aman serta mendukung prestasi siswa.",
            'vision' => 'Menjadi sekolah kejuruan unggul yang menghasilkan lulusan berkarakter, kompeten, mandiri, dan siap bersaing di era global.',
            'mission' => "Menyelenggarakan pembelajaran berbasis kompetensi dan kebutuhan industri.\nMembentuk peserta didik yang disiplin, jujur, kreatif, dan bertanggung jawab.\nMengembangkan budaya literasi, inovasi, dan kewirausahaan.\nMemperkuat kemitraan dengan dunia usaha dan dunia industri.",
            'academic_info' => "SMK Negeri Contoh menggunakan kurikulum yang menekankan penguasaan kompetensi keahlian, praktik industri, dan pembelajaran berbasis proyek.\n\nProgram keahlian yang dikembangkan meliputi teknologi informasi, bisnis manajemen, dan layanan profesional. Kegiatan akademik didukung oleh praktik laboratorium, bimbingan karier, kelas industri, dan evaluasi pembelajaran berkala.",
            'maps_embed' => null,
            'map_embed_url' => null,
        ]);

        $profile->save();
    }
}
