<?php

namespace Tests\Feature\Attendance;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StampCorrectionRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_correction()
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->post("/attendance/request/{$attendance->id}", [
                'requested_clock_in' => '09:00',
                'requested_clock_out' => '18:00',
                'note' => '修正申請',
            ]);

        $this->assertDatabaseHas(
            'stamp_correction_requests',
            [
                'attendance_id' => $attendance->id,
                'note' => '修正申請',
                'status' => 'pending',
            ]
        );
    }

    public function test_note_is_required()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->post(
            route('attendance.request', $attendance->id),
            [
                'requested_clock_in' => '09:00',
                'requested_clock_out' => '18:00',
                'note' => '',
            ]
        );

    $response->assertSessionHasErrors([
        'note',
    ]);
    }

    public function test_clock_in_must_be_before_clock_out()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->post(
            route('attendance.request', $attendance->id),
            [
                'requested_clock_in' => '18:00',
                'requested_clock_out' => '09:00',
                'note' => '修正',
            ]
        );

    $response->assertSessionHasErrors([
        'requested_clock_out',
    ]);
    }

    public function test_break_start_must_be_before_clock_out()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->post(route('attendance.request', $attendance->id), [
            'requested_clock_in' => '09:00',
            'requested_clock_out' => '18:00',
            'breaks' => [
                [
                    'break_start' => '19:00',
                    'break_end' => '19:30',
                ]
            ],
            'note' => '修正',
        ]);

    $response->assertSessionHasErrors([
        'breaks.0.break_start'
    ]);
    }

    public function test_break_end_must_be_before_clock_out()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->post(route('attendance.request', $attendance->id), [
            'requested_clock_in' => '09:00',
            'requested_clock_out' => '18:00',
            'breaks' => [
                [
                    'break_start' => '17:00',
                    'break_end' => '19:00',
                ]
            ],
            'note' => '修正',
        ]);

    $response->assertSessionHasErrors([
        'breaks.0.break_end'
    ]);
    }
}