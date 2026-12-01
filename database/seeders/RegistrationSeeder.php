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
        $mahasiswa = User::mahasiswa()->orderBy('id')->take(6)->get();
        $events = Event::orderBy('id')->get();

        if ($mahasiswa->isEmpty() || $events->isEmpty()) {
            return;
        }

        foreach ($events as $event) {
            foreach ($mahasiswa as $mhs) {
                Registration::firstOrCreate(
                    ['user_id' => $mhs->id, 'event_id' => $event->id],
                    ['tanggal_daftar' => now()]
                );
            }
        }
    }
}
