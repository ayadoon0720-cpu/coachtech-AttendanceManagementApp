<?php

namespace Tests\Feature\Attendance;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\AttendanceBreak;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttendanceDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendance_detail_is_displayed()
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get("/attendance/detail/{$attendance->id}");

        $response->assertStatus(200);
        $response->assertSee('勤怠詳細');
    }

    public function test_user_name_is_displayed()
    {
    $user = User::factory()->create([
        'name' => '山田太郎',
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->get(route('attendance.show', $attendance->id));

    $response->assertSee('山田太郎');
    }

    public function test_clock_in_and_clock_out_are_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
        'clock_in' => '09:00:00',
        'clock_out' => '18:00:00',
    ]);

    $response = $this->actingAs($user)
        ->get(route('attendance.show', $attendance->id));

    $response->assertSee('09:00');
    $response->assertSee('18:00');
    }

    public function test_attendance_date_is_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
        'date' => '2025-05-01',
    ]);

    $response = $this->actingAs($user)
        ->get("/attendance/detail/{$attendance->id}");

    $response->assertStatus(200);

    $response->assertSee('2025年');
    $response->assertSee('5月1日');
    }

    public function test_break_time_is_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    AttendanceBreak::create([
        'attendance_id' => $attendance->id,
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
    ]);

    $response = $this->actingAs($user)
        ->get("/attendance/detail/{$attendance->id}");

    $response->assertStatus(200);

    $response->assertSee('12:00');
    $response->assertSee('13:00');
    }

    public function test_note_is_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $request = \App\Models\StampCorrectionRequest::create([
        'user_id' => $user->id,
        'attendance_id' => $attendance->id,
        'requested_clock_in' => '09:00:00',
        'requested_clock_out' => '18:00:00',
        'note' => '電車遅延',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/detail/' . $attendance->id);

    $response->assertStatus(200);
    $response->assertSee('電車遅延');
    }
}
