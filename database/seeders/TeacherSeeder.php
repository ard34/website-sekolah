<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            ['Siti Rahmawati, S.Pd.', '198001012006042001', 'Wakil Kepala Sekolah Kurikulum', 'Matematika', true],
            ['Budi Santoso, S.Kom.', '198305142008011002', 'Ketua Program Keahlian RPL', 'Pemrograman Web', true],
            ['Dewi Lestari, S.Pd.', '198706202010012003', 'Guru Produktif', 'Basis Data', true],
            ['Hendra Wijaya, S.T.', '198904112011011004', 'Guru Produktif', 'Jaringan Komputer', true],
            ['Nur Aini, M.Pd.', '197912052005012005', 'Guru Bahasa Indonesia', 'Bahasa Indonesia', true],
            ['Rizky Pratama, S.Pd.', '199101082015031006', 'Guru BK', 'Bimbingan Konseling', true],
            ['Maya Kartika, S.E.', '198811182012012007', 'Guru Produktif', 'Administrasi Perkantoran', false],
            ['Agus Firmansyah, S.Pd.', '198210302007011008', 'Guru Olahraga', 'PJOK', false],
        ];

        foreach ($teachers as $index => [$name, $nip, $position, $subject, $active]) {
            Teacher::updateOrCreate(
                ['nip' => $nip],
                [
                    'name' => $name,
                    'position' => $position,
                    'subject' => $subject,
                    'photo' => null,
                    'description' => "Tenaga pendidik SMK Negeri Contoh yang berperan dalam pembelajaran {$subject} dan pembinaan karakter siswa.",
                    'bio' => "Tenaga pendidik bidang {$subject}.",
                    'is_active' => $active,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
