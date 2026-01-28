<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mapel = [
            [
                'kode_mapel' => 'MTK',
                'nama_mapel' => 'Matematika',
                'deskripsi' => 'Mata pelajaran matematika dasar dan lanjutan untuk semua jenjang kelas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'IPA',
                'nama_mapel' => 'Ilmu Pengetahuan Alam',
                'deskripsi' => 'Mata pelajaran IPA meliputi Fisika, Kimia, dan Biologi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'IPS',
                'nama_mapel' => 'Ilmu Pengetahuan Sosial',
                'deskripsi' => 'Mata pelajaran IPS meliputi Geografi, Sejarah, Ekonomi, dan Sosiologi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'BIND',
                'nama_mapel' => 'Bahasa Indonesia',
                'deskripsi' => 'Mata pelajaran bahasa Indonesia untuk meningkatkan kemampuan berbahasa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'BING',
                'nama_mapel' => 'Bahasa Inggris',
                'deskripsi' => 'Mata pelajaran bahasa Inggris untuk komunikasi internasional',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'PJOK',
                'nama_mapel' => 'Pendidikan Jasmani dan Kesehatan',
                'deskripsi' => 'Mata pelajaran olahraga dan kesehatan untuk kebugaran siswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'SENI',
                'nama_mapel' => 'Seni Budaya',
                'deskripsi' => 'Mata pelajaran seni musik, seni tari, dan seni rupa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'PKN',
                'nama_mapel' => 'Pendidikan Kewarganegaraan',
                'deskripsi' => 'Mata pelajaran pendidikan kewarganegaraan dan moral pancasila',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'INFO',
                'nama_mapel' => 'Informatika',
                'deskripsi' => 'Mata pelajaran teknologi informasi, pemrograman, dan komputer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'PAI',
                'nama_mapel' => 'Pendidikan Agama Islam',
                'deskripsi' => 'Mata pelajaran pendidikan agama Islam dan budi pekerti',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'BJAWA',
                'nama_mapel' => 'Bahasa Jawa',
                'deskripsi' => 'Mata pelajaran bahasa daerah Jawa untuk melestarikan budaya lokal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mapel' => 'PRAKARYA',
                'nama_mapel' => 'Prakarya',
                'deskripsi' => 'Mata pelajaran keterampilan dan kerajinan tangan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('tbl_mapel')->insert($mapel);
    }
}