<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Seeder;

class CategoryEventSeeder extends Seeder
{
    public function run(): void
    {
        $seminar = Category::updateOrCreate(
            ['nama' => 'Seminar'],
            ['deskripsi' => 'Seminar teknologi, kuliah umum, dan talkshow karier IT.']
        );
        $workshop = Category::updateOrCreate(
            ['nama' => 'Workshop'],
            ['deskripsi' => 'Pelatihan teknis dan praktik langsung (coding, desain, tools).']
        );
        $kompetisi = Category::updateOrCreate(
            ['nama' => 'Kompetisi'],
            ['deskripsi' => 'Lomba pemrograman, UI/UX, hackathon, dan karya tulis ilmiah.']
        );
        $kemahasiswaan = Category::updateOrCreate(
            ['nama' => 'Kemahasiswaan'],
            ['deskripsi' => 'Kegiatan himpunan, rapat kerja, dan pembinaan mahasiswa.']
        );
        // Kategori kosong (tanpa kegiatan) untuk memudahkan demo hapus kategori
        Category::updateOrCreate(
            ['nama' => 'Sertifikasi'],
            ['deskripsi' => 'Uji kompetensi atau sertifikasi keahlian mahasiswa.']
        );

        Event::updateOrCreate(
            ['judul' => 'Seminar Nasional AI & Masa Depan Software Engineering'],
            [
                'category_id' => $seminar->id,
                'deskripsi'   => 'Seminar kuliah umum yang membahas perkembangan kecerdasan buatan (AI), penerapannya dalam siklus pengembangan perangkat lunak modern, serta kesiapan karier mahasiswa Informatika di era industri digital.',
                'tanggal'     => now()->subDays(4)->toDateString(),
                'waktu_mulai' => '09:00:00',
                'lokasi'      => 'Gedung Soetardjo Universitas Jember',
            ]
        );

        Event::updateOrCreate(
            ['judul' => 'Workshop Git & Kolaborasi Tim untuk Pemula'],
            [
                'category_id' => $workshop->id,
                'deskripsi'   => 'Pelatihan praktik langsung penggunaan Git dan GitHub untuk pengelolaan versi kode, alur kerja branching dan pull request, serta penyelesaian konflik kode dalam pengerjaan proyek tim.',
                'tanggal'     => now()->subDays(1)->toDateString(),
                'waktu_mulai' => '13:00:00',
                'lokasi'      => 'Lab Pemrograman 1, Gedung C Fasilkom UNEJ',
            ]
        );

        Event::updateOrCreate(
            ['judul' => 'Bootcamp Laravel 13: Build Web App from Scratch'],
            [
                'category_id' => $workshop->id,
                'deskripsi'   => 'Pelatihan intensif membangun aplikasi web dinamis menggunakan framework Laravel 13, mencakup perancangan routing, middleware, migration, Eloquent ORM, validasi form, dan tampilan responsif dengan Bootstrap.',
                'tanggal'     => now()->addDays(3)->toDateString(),
                'waktu_mulai' => '08:30:00',
                'lokasi'      => 'Lab Rekayasa Perangkat Lunak (RPL), Fasilkom UNEJ',
            ]
        );

        Event::updateOrCreate(
            ['judul' => 'Fasilkom Hackathon 2026'],
            [
                'category_id' => $kompetisi->id,
                'deskripsi'   => 'Kompetisi pengembangan solusi perangkat lunak berbasis web dan mobile tingkat fakultas yang menantang mahasiswa merancang prototipe aplikasi inovatif untuk permasalahan kampus dan masyarakat.',
                'tanggal'     => now()->addDays(7)->toDateString(),
                'waktu_mulai' => '08:00:00',
                'lokasi'      => 'Aula Lantai 3, Gedung Fasilkom UNEJ',
            ]
        );

        Event::updateOrCreate(
            ['judul' => 'Upgrading & Rapat Kerja Pengurus HMIF'],
            [
                'category_id' => $kemahasiswaan->id,
                'deskripsi'   => 'Kegiatan pembekalan organisasi dan penyusunan program kerja tahunan bagi pengurus Himpunan Mahasiswa Informatika guna menyelaraskan agenda akademik, kemahasiswaan, dan pengabdian masyarakat.',
                'tanggal'     => now()->addDays(10)->toDateString(),
                'waktu_mulai' => '15:00:00',
                'lokasi'      => 'Ruang Kuliah 2.1, Gedung A Fasilkom UNEJ',
            ]
        );
    }
}
