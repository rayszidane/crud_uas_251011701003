<?php

namespace Database\Seeders;

use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Rekam Medis',
                'username' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        $samples = [
            [
                'id_pasien' => 'RM-001',
                'gambar' => 'rekam-medis/rm01.jpeg',
                'nama_pasien' => 'Rizky Pratama',
                'diagnosa' => 'Batuk Pilek & Tenggorokan Gatal',
                'dokter' => 'dr. Nadia Kusuma',
                'tanggal_kunjungan' => '2026-12-01',
            ],
            [
                'id_pasien' => 'RM-002',
                'gambar' => 'rekam-medis/rm02.jpeg',
                'nama_pasien' => 'Siti Aminah',
                'diagnosa' => 'Asam Lambung Naik & Perih Ulu Hati',
                'dokter' => 'dr. Hendra Wijaya',
                'tanggal_kunjungan' => '2026-12-02',
            ],
            [
                'id_pasien' => 'RM-003',
                'gambar' => 'rekam-medis/rm03.jpeg',
                'nama_pasien' => 'Dimas Saputra',
                'diagnosa' => 'Sakit Kepala & Kurang Tidur',
                'dokter' => 'dr. Nadia Kusuma',
                'tanggal_kunjungan' => '2026-12-03',
            ],
            [
                'id_pasien' => 'RM-004',
                'gambar' => 'rekam-medis/rm04.jpeg',
                'nama_pasien' => 'Aulia Rahmawati',
                'diagnosa' => 'Demam Ringan & Badan Lemas',
                'dokter' => 'dr. Bayu Santoso',
                'tanggal_kunjungan' => '2026-12-04',
            ],
            [
                'id_pasien' => 'RM-005',
                'gambar' => 'rekam-medis/rm05.jpeg',
                'nama_pasien' => 'Fajar Nugroho',
                'diagnosa' => 'Pegal Otot & Nyeri Leher',
                'dokter' => 'dr. Hendra Wijaya',
                'tanggal_kunjungan' => '2026-12-06',
            ],
            [
                'id_pasien' => 'RM-006',
                'gambar' => 'rekam-medis/rm06.jpeg',
                'nama_pasien' => 'Nabila Putri',
                'diagnosa' => 'Bersin-Bersin & Hidung Tersumbat',
                'dokter' => 'dr. Nadia Kusuma',
                'tanggal_kunjungan' => '2026-12-08',
            ],
            [
                'id_pasien' => 'RM-007',
                'gambar' => 'rekam-medis/rm07.jpeg',
                'nama_pasien' => 'Andi Kurniawan',
                'diagnosa' => 'Perut Kembung & Mual Ringan',
                'dokter' => 'dr. Bayu Santoso',
                'tanggal_kunjungan' => '2026-12-09',
            ],
            [
                'id_pasien' => 'RM-008',
                'gambar' => 'rekam-medis/rm08.jpeg',
                'nama_pasien' => 'Maya Lestari',
                'diagnosa' => 'Pusing Ringan & Dehidrasi',
                'dokter' => 'dr. Hendra Wijaya',
                'tanggal_kunjungan' => '2026-12-11',
            ],
            [
                'id_pasien' => 'RM-009',
                'gambar' => 'rekam-medis/rm09.jpeg',
                'nama_pasien' => 'Bagas Aditya',
                'diagnosa' => 'Batuk Kering & Suara Serak',
                'dokter' => 'dr. Nadia Kusuma',
                'tanggal_kunjungan' => '2026-12-13',
            ],
            [
                'id_pasien' => 'RM-010',
                'gambar' => 'rekam-medis/rm10.jpeg',
                'nama_pasien' => 'Dewi Anggraini',
                'diagnosa' => 'Kelelahan & Nyeri Sendi Ringan',
                'dokter' => 'dr. Bayu Santoso',
                'tanggal_kunjungan' => '2026-12-14',
            ],
        ];

        foreach ($samples as $row) {
            RekamMedis::updateOrCreate(
                ['id_pasien' => $row['id_pasien']],
                $row
            );
        }
    }
}