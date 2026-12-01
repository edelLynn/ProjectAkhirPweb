<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::mahasiswa()->orderBy('id')->get();
        if ($mahasiswa->isEmpty()) {
            return;
        }

        $events = Event::orderBy('id')->get()->keyBy('judul');

        // 1. Event lampau 1: 6 mahasiswa terdaftar (untuk laporan rekap penuh)
        if ($seminar = $events->get('Seminar Nasional AI & Masa Depan Software Engineering')) {
            foreach ($mahasiswa->take(6) as $mhs) {
                Registration::firstOrCreate(
                    ['user_id' => $mhs->id, 'event_id' => $seminar->id],
                    ['tanggal_daftar' => now()->subDays(7)]
                );
            }
        }

        // 2. Event lampau 2: 5 mahasiswa terdaftar (sebagian belum dicatat kehadirannya)
        if ($git = $events->get('Workshop Git & Kolaborasi Tim untuk Pemula')) {
            foreach ($mahasiswa->take(5) as $mhs) {
                Registration::firstOrCreate(
                    ['user_id' => $mhs->id, 'event_id' => $git->id],
                    ['tanggal_daftar' => now()->subDays(3)]
                );
            }
        }

        // 3. Event mendatang 1: mhs2..mhs4 terdaftar, mhs1 belum terdaftar (bisa demo daftar mandiri)
        if ($bootcamp = $events->get('Bootcamp Laravel 13: Build Web App from Scratch')) {
            foreach ($mahasiswa->slice(1, 3) as $mhs) {
                Registration::firstOrCreate(
                    ['user_id' => $mhs->id, 'event_id' => $bootcamp->id],
                    ['tanggal_daftar' => now()]
                );
            }
        }

        // 4. Event mendatang 2: mhs1 & mhs2 terdaftar (bisa demo pencegahan daftar ganda / batal daftar)
        if ($hackathon = $events->get('Fasilkom Hackathon 2026')) {
            foreach ($mahasiswa->take(2) as $mhs) {
                Registration::firstOrCreate(
                    ['user_id' => $mhs->id, 'event_id' => $hackathon->id],
                    ['tanggal_daftar' => now()]
                );
            }
        }

        // 5. Event "Upgrading & Rapat Kerja Pengurus HMIF" sengaja dibiarkan tanpa pendaftar
        //    agar bisa didemokan untuk fitur hapus kegiatan.
    }
}
