<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profil')->insert([
            'id' => 1,
            'nama' => 'Rasya Zia Nawfalry',
            'email' => 'rasyazia06@gmail.com',
            'telepon' => '-',
            'alamat' => 'Jakarta, Indonesia',
        ]);

        DB::table('tbl_skill')->insert([
            ['nama_skill' => 'PHP & Laravel', 'tingkat' => 'Menengah'],
            ['nama_skill' => 'MySQL', 'tingkat' => 'Menengah'],
            ['nama_skill' => 'Tailwind CSS', 'tingkat' => 'Menengah'],
            ['nama_skill' => '2D Game Development', 'tingkat' => 'Menengah'],
            ['nama_skill' => 'Jaringan Komputer (TKJ)', 'tingkat' => 'Mahir'],
        ]);

        DB::table('tbl_portofolio')->insert([
            [
                'kategori' => 'Web Development',
                'judul_projek' => 'Website Portofolio Laravel',
                'deskripsi' => 'Aplikasi portofolio dinamis berbasis PHP Laravel dan MySQL dengan tampilan Tailwind CSS.',
                'link_projek' => 'https://github.com/rasyaziaven',
            ],
            [
                'kategori' => 'Game Development',
                'judul_projek' => 'Indie 2D Game Project',
                'deskripsi' => 'Pengembangan game 2D dengan fokus pada logika pemrograman dan mekanik permainan.',
                'link_projek' => 'https://github.com/rasyaziaven',
            ],
        ]);

        DB::table('tbl_pendidikan')->insert([
            [
                'jenjang' => 'S1',
                'institusi' => 'Universitas Paramadina',
                'tahun_mulai' => '2024',
                'tahun_selesai' => 'Sekarang',
                'keterangan' => 'Teknik Informatika',
            ],
            [
                'jenjang' => 'SMK',
                'institusi' => 'SMK Jurusan TKJ',
                'tahun_mulai' => '2021',
                'tahun_selesai' => '2024',
                'keterangan' => 'Teknik Komputer dan Jaringan',
            ],
        ]);
    }
}
