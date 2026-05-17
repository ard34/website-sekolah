<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contacts = [
            ['Rina Wulandari', 'rina@example.test', '0812340001', 'Informasi PPDB', 'Mohon informasi jadwal dan persyaratan pendaftaran peserta didik baru.', false],
            ['Andi Prasetyo', 'andi@example.test', '0812340002', 'Kunjungan Sekolah', 'Kami ingin menanyakan prosedur kunjungan ke sekolah untuk melihat fasilitas pembelajaran.', true],
            ['Murniati', 'murniati@example.test', null, 'Informasi Akademik', 'Apakah sekolah memiliki program praktik industri untuk siswa kelas XI?', false],
            ['Fajar Nugroho', 'fajar@example.test', '0812340004', 'Kerja Sama Industri', 'Perusahaan kami ingin membuka peluang kerja sama magang siswa.', true],
            ['Lestari Dewi', 'lestari@example.test', '0812340005', 'Ekstrakurikuler', 'Mohon informasi daftar ekstrakurikuler yang tersedia di sekolah.', false],
        ];

        foreach ($contacts as [$name, $email, $phone, $subject, $message, $read]) {
            Contact::updateOrCreate(
                [
                    'email' => $email,
                    'subject' => $subject,
                ],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'message' => $message,
                    'is_read' => $read,
                    'read_at' => $read ? now()->subDays(1) : null,
                ]
            );
        }
    }
}
