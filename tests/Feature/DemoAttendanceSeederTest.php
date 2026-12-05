<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\User;
use Database\Seeders\DemoAttendanceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DemoAttendanceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_twelve_members_with_a_mix_of_attendance_states(): void
    {
        $this->travelTo(Carbon::parse('2026-12-04 18:00:00', 'UTC'));

        $this->seed(DemoAttendanceSeeder::class);
        $this->seed(DemoAttendanceSeeder::class);

        $this->assertDatabaseCount('members', 12);
        $this->assertDatabaseCount('attendances', 8);
        $this->assertSame(4, Attendance::whereNotNull('check_out')->count());
        $this->assertSame(4, Attendance::whereNull('check_out')->count());
        $this->assertSame(4, Member::doesntHave('attendances')->count());
        $this->assertSame(['2026-12-05'], Attendance::distinct()->pluck('attendance_date')->all());
        $this->assertSame(0, Attendance::whereColumn('check_out', '<', 'check_in')->count());
        $this->assertSame(0, Attendance::where('check_in', '>', '01:00:00')->count());
        $this->assertDatabaseCount('users', 0);
    }

    public function test_demo_seeder_preserves_existing_accounts_collisions_and_attendance(): void
    {
        $this->travelTo(Carbon::parse('2026-12-05 19:00:00', 'Asia/Jakarta'));

        $admin = User::factory()->create();
        $adminAttributes = $admin->fresh()->getAttributes();
        $existing = Member::create([
            'code' => 'DEMO-HDS-01',
            'name' => 'Anggota yang sudah ada',
            'role' => 'Staf',
        ]);
        $unrelated = Member::create(['code' => 'EX-01', 'name' => 'Anggota lain']);
        $demo = Member::create([
            'code' => 'DEMO-HDS-02',
            'name' => 'Demo Biru',
            'role' => 'Layanan pelanggan',
        ]);
        $attendance = $demo->attendances()->create([
            'attendance_date' => '2026-12-05',
            'check_in' => '08:00:00',
            'check_out' => '15:30:00',
        ]);

        $this->seed(DemoAttendanceSeeder::class);
        $this->seed(DemoAttendanceSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($adminAttributes, $admin->fresh()->getAttributes());
        $this->assertDatabaseCount('members', 13);
        $this->assertSame('Anggota yang sudah ada', $existing->fresh()->name);
        $this->assertSame('Staf', $existing->fresh()->role);
        $this->assertFalse($existing->attendances()->exists());
        $this->assertFalse($unrelated->attendances()->exists());
        $this->assertSame('08:00:00', $attendance->fresh()->check_in);
        $this->assertSame('15:30:00', $attendance->fresh()->check_out);
        $this->assertDatabaseCount('attendances', 7);
    }
}
