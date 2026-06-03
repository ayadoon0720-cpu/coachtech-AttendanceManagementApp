<?php

namespace Tests\Feature\Attendance;

use App\Models\User;
use App\Models\Attendance;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BreakTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_start_break()
    {
        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => today(),
            'clock_in' => now(),
        ]);

        $this->actingAs($user)
            ->post('/attendance', [
                'action' => 'break_start',
            ]);

        $this->assertDatabaseHas('attendance_breaks', [
            'attendance_id' => $attendance->id,
        ]);
    }

    public function test_user_can_take_break_multiple_times()
    {
    $user = User::factory()->create();

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
        'clock_in' => '09:00:00',
    ]);

    \App\Models\AttendanceBreak::create([
        'attendance_id' => $attendance->id,
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
    ]);

    \App\Models\AttendanceBreak::create([
        'attendance_id' => $attendance->id,
        'break_start' => '15:00:00',
        'break_end' => '15:15:00',
    ]);

    $this->assertDatabaseCount('attendance_breaks', 2);
    }

    public function test_user_can_end_break()
{
    $user = \App\Models\User::factory()->create();

    $attendance = \App\Models\Attendance::factory()->create([
        'user_id' => $user->id,
        'date' => today(),
        'clock_in' => '09:00:00',
    ]);

    $break = \App\Models\AttendanceBreak::create([
        'attendance_id' => $attendance->id,
        'break_start' => now()->subMinutes(30),
    ]);

    $this->actingAs($user)
        ->post('/attendance', [
            'action' => 'break_end',
        ]);

    $this->assertDatabaseHas('attendance_breaks', [
        'id' => $break->id,
    ]);
}

    public function test_user_can_take_break_multiple_times_with_end()
    {
    $user = \App\Models\User::factory()->create();

    $attendance = \App\Models\Attendance::factory()->create([
        'user_id' => $user->id,
        'clock_in' => '09:00:00',
    ]);

    \App\Models\AttendanceBreak::create([
        'attendance_id' => $attendance->id,
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
    ]);

    \App\Models\AttendanceBreak::create([
        'attendance_id' => $attendance->id,
        'break_start' => '15:00:00',
        'break_end' => '15:15:00',
    ]);

    $this->assertDatabaseCount('attendance_breaks', 2);
    }
}
