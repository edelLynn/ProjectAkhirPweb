<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $seminar = Event::where('judul', 'Seminar Nasional AI & Masa Depan Software Engineering')->first();
        if ($seminar) {
            $regs = Registration::where('event_id', $seminar->id)->orderBy('id')->get();
            foreach ($regs as $i => $registration) {
                $isHadir = $i % 4 !== 3; // mayoritas hadir, sebagian alpa
                Attendance::updateOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'status' => $isHadir ? 'hadir' : 'alpa',
                        'waktu_dicatat' => now()->subDays(4),
                        'catatan' => $isHadir ? null : 'Tidak hadir tanpa keterangan',
                    ]
                );
            }
        }

        // Pada Workshop Git, catat 3 peserta pertama saja agar 2 sisanya "Belum dicatat" untuk demo live
        $git = Event::where('judul', 'Workshop Git & Kolaborasi Tim untuk Pemula')->first();
        if ($git) {
            $regs = Registration::where('event_id', $git->id)->orderBy('id')->take(3)->get();
            foreach ($regs as $i => $registration) {
                Attendance::updateOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'status' => $i === 2 ? 'alpa' : 'hadir',
                        'waktu_dicatat' => now()->subDay(),
                        'catatan' => null,
                    ]
                );
            }
        }
    }
}
