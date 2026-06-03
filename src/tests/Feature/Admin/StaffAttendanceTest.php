<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StaffAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_attendance_is_displayed()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($admin)
            ->get("/admin/attendance/staff/{$user->id}");

        $response->assertStatus(200);
        $response->assertSee($user->name);
    }

    public function test_staff_attendance_records_are_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $staff = User::factory()->create([
        'role' => 'user',
    ]);

    Attendance::factory()->create([
        'user_id' => $staff->id,
        'date' => today(),
        'clock_in' => '09:00:00',
        'clock_out' => '18:00:00',
    ]);

    $response = $this->actingAs($admin)
        ->get("/admin/attendance/staff/{$staff->id}");

    $response->assertStatus(200);

    $response->assertSee('09:00');
    $response->assertSee('18:00');
    }

    public function test_previous_month_can_be_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $staff = User::factory()->create();

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/staff/'.$staff->id.'?month=2026-05');

    $response->assertStatus(200);
    }

    public function test_next_month_can_be_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $staff = User::factory()->create();

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/staff/'.$staff->id.'?month=2026-07');

    $response->assertStatus(200);
    }

    public function test_staff_attendance_detail_navigation()
    {
    $admin = \App\Models\User::factory()->create([
        'role' => 'admin',
    ]);

    $user = \App\Models\User::factory()->create();

    $attendance = \App\Models\Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/' . $attendance->id);

    $response->assertStatus(200);
    }
}
