<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRegistrationAndAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_registrations_and_record_hadir_alpa(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $mhs = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim' => '252410103099',
        ]);
        $category = Category::create(['nama' => 'Workshop']);
        $event = Event::create([
            'category_id' => $category->id,
            'judul' => 'Workshop Web',
            'tanggal' => now()->addDays(3)->toDateString(),
            'waktu_mulai' => '09:00:00',
        ]);

        // Mahasiswa dilarang mengakses kelola pendaftaran admin
        $this->actingAs($mhs)
            ->get(route('admin.pendaftaran.index'))
            ->assertForbidden();

        // Admin menambah pendaftaran mahasiswa
        $this->actingAs($admin)
            ->post(route('admin.pendaftaran.store'), [
                'user_id' => $mhs->id,
                'event_id' => $event->id,
            ])
            ->assertRedirect(route('admin.pendaftaran.index'));

        $registration = Registration::where('user_id', $mhs->id)
            ->where('event_id', $event->id)
            ->firstOrFail();

        // Admin mencatat status 'hadir'
        $this->actingAs($admin)
            ->post(route('kehadiran.simpan'), [
                'save_row' => $registration->id,
                'status' => [$registration->id => 'hadir'],
                'catatan' => [$registration->id => 'Tepat waktu'],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'registration_id' => $registration->id,
            'status' => 'hadir',
            'catatan' => 'Tepat waktu',
        ]);

        // Laporan menampilkan status Hadir
        $this->actingAs($admin)
            ->get(route('kehadiran.laporan.detail', $event))
            ->assertOk()
            ->assertSee('Hadir');

        // Admin menghapus pendaftaran
        $this->actingAs($admin)
            ->delete(route('admin.pendaftaran.destroy', $registration))
            ->assertRedirect(route('admin.pendaftaran.index'));

        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
        $this->assertEquals(0, Attendance::count());
    }

    public function test_superadmin_can_create_admin_and_mahasiswa_while_admin_cannot_modify_superadmin(): void
    {
        $superadmin = User::create([
            'name' => 'Superadmin Eventra',
            'email' => 'superadmin@eventra.test',
            'password' => 'password',
            'role' => 'admin',
            'nim' => '232400010001',
        ]);
        $admin = User::create([
            'name' => 'Admin Biasa',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Superadmin bisa membuat akun admin dan mahasiswa
        $this->actingAs($superadmin)
            ->post(route('participants.store'), [
                'name' => 'Admin Baru',
                'email' => 'adminbaru@example.test',
                'role' => 'admin',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('participants.index'));

        $this->assertDatabaseHas('users', ['email' => 'adminbaru@example.test', 'role' => 'admin']);

        // Admin biasa tidak bisa mengubah atau menghapus superadmin
        $this->actingAs($admin)
            ->get(route('participants.edit', $superadmin))
            ->assertForbidden();

        $this->actingAs($admin)
            ->put(route('participants.update', $superadmin), [
                'name' => 'Hacked',
                'email' => 'superadmin@eventra.test',
                'role' => 'mahasiswa',
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('participants.destroy', $superadmin))
            ->assertRedirect(route('participants.index'));

        $this->assertDatabaseHas('users', ['id' => $superadmin->id]);
    }

    public function test_database_seeder_populates_all_tables(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThan(0, User::count());
        $this->assertGreaterThan(0, Category::count());
        $this->assertGreaterThan(0, Event::count());
        $this->assertGreaterThan(0, Registration::count());
        $this->assertGreaterThan(0, Attendance::count());
    }
}
