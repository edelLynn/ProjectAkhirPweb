<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $registrations = Registration::orderBy('id')->get();
        $statuses = ['hadir', 'hadir', 'alpa'];

        foreach ($registrations as $index => $registration) {
            $status = $statuses[$index % count($statuses)];

            Attendance::updateOrCreate(
                ['registration_id' => $registration->id],
                [
                    'status' => $status,
                    'waktu_dicatat' => now(),
                    'catatan' => null,
                ]
            );
        }
    }
}
