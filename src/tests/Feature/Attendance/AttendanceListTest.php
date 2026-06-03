<?php

namespace Tests\Feature\Attendance;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttendanceListTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendance_list_is_displayed()
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        Attendance::factory()->create([
            'user_id' => $user->id,
            'date' => '2025-05-01',
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
        ]);

        $response = $this->actingAs($user)
            ->get('/attendance/list');

        $response->assertStatus(200);
        $response->assertSee('勤怠一覧');
    }

    public function test_current_month_is_displayed()
    {
    $user = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/list');

    $response->assertStatus(200);

    $response->assertSee(now()->format('Y/m'));
    }

    public function test_previous_month_can_be_displayed()
    {
    $user = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $previousMonth = now()->subMonth()->format('Y-m');

    $response = $this->actingAs($user)
        ->get('/attendance/list?month=' . $previousMonth);

    $response->assertStatus(200);
    }

    public function test_next_month_can_be_displayed()
    {
    $user = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $nextMonth = now()->addMonth()->format('Y-m');

    $response = $this->actingAs($user)
        ->get('/attendance/list?month=' . $nextMonth);

    $response->assertStatus(200);
    }

    public function test_attendance_detail_link_destination()
    {
    $user = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/detail/' . $attendance->id);

    $response->assertStatus(200);
    }

    public function test_clock_in_time_is_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    Attendance::factory()->create([
        'user_id' => $user->id,
        'date' => today(),
        'clock_in' => '09:00:00',
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/list');

    $response->assertSee('09:00');
    }

    public function test_break_time_is_displayed_in_list()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
        'date' => today(),
    ]);

    \App\Models\AttendanceBreak::create([
        'attendance_id' => $attendance->id,
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/list');

    $response->assertSee('1:00');
    }

    public function test_clock_out_time_is_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    Attendance::factory()->create([
        'user_id' => $user->id,
        'date' => today(),
        'clock_out' => '18:00:00',
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/list');

    $response->assertSee('18:00');
    }

    public function test_only_own_attendance_is_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $other = User::factory()->create();

    Attendance::factory()->create([
        'user_id' => $user->id,
        'date' => today(),
        'clock_in' => '09:00:00',
    ]);

    Attendance::factory()->create([
        'user_id' => $other->id,
        'date' => today(),
        'clock_in' => '10:00:00',
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/list');

    $response->assertSee('09:00');
    $response->assertDontSee('10:00');
    }
}