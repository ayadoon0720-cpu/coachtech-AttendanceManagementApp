<?php

namespace Tests\Feature\Attendance;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\StampCorrectionRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StampCorrectionListTest extends TestCase
{
    use RefreshDatabase;

    public function test_stamp_correction_list_is_displayed()
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->get('/stamp_correction_request/list');

        $response->assertStatus(200);
        $response->assertSee('申請一覧');
    }

    public function test_approved_requests_are_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    StampCorrectionRequest::create([
        'user_id' => $user->id,
        'attendance_id' => $attendance->id,
        'requested_clock_in' => '10:00:00',
        'requested_clock_out' => '19:00:00',
        'note' => '承認済み申請',
        'status' => 'approved',
    ]);

    $response = $this->actingAs($user)
        ->get(route('stamp_correction.index'));

    $response->assertStatus(200);

    $response->assertSee('承認済み申請');
    }

    public function test_pending_requests_are_displayed()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    StampCorrectionRequest::create([
        'user_id' => $user->id,
        'attendance_id' => $attendance->id,
        'requested_clock_in' => '09:00:00',
        'requested_clock_out' => '18:00:00',
        'note' => '修正申請',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($user)
        ->get('/stamp_correction_request/list');

    $response->assertStatus(200);

    $response->assertSee('修正申請');
    }

    public function test_detail_redirects_to_attendance_detail()
    {
    $user = \App\Models\User::factory()->create();

    $attendance = \App\Models\Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance/detail/' . $attendance->id);

    $response->assertStatus(200);
    }
}