<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\StampCorrectionRequest;
use App\Models\CorrectionRequestBreak;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StampCorrectionApproveTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_approve_page()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $request = StampCorrectionRequest::factory()->create([
            'user_id' => $user->id,
            'attendance_id' => $attendance->id,
        ]);

        $response = $this->actingAs($admin)
            ->get("/admin/stamp_correction_request/approve/{$request->id}");

        $response->assertStatus(200);
        $response->assertSee('勤怠詳細');
    }

    public function test_admin_can_approve_correction_request()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $user = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
        'clock_in' => '09:00:00',
        'clock_out' => '18:00:00',
    ]);

    $request = StampCorrectionRequest::create([
        'user_id' => $user->id,
        'attendance_id' => $attendance->id,
        'requested_clock_in' => '10:00:00',
        'requested_clock_out' => '19:00:00',
        'note' => '修正申請',
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->post(route(
            'admin.stamp_correction.approve',
            $request->id
        ));

    $this->assertDatabaseHas('attendances', [
        'id' => $attendance->id,
        'clock_in' => '10:00:00',
        'clock_out' => '19:00:00',
    ]);

    $this->assertDatabaseHas(
        'stamp_correction_requests',
        [
            'id' => $request->id,
            'status' => 'approved',
        ]
    );
    }

    public function test_breaks_are_updated_when_request_is_approved()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $request = StampCorrectionRequest::create([
        'user_id' => $user->id,
        'attendance_id' => $attendance->id,
        'requested_clock_in' => '09:00:00',
        'requested_clock_out' => '18:00:00',
        'note' => '修正',
        'status' => 'pending',
    ]);

    CorrectionRequestBreak::create([
        'stamp_correction_request_id' => $request->id,
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
    ]);

    $this->actingAs($admin)
        ->post(route(
            'admin.stamp_correction.approve',
            $request->id
        ));

    $this->assertDatabaseHas(
        'attendance_breaks',
        [
            'attendance_id' => $attendance->id,
            'break_start' => '12:00:00',
            'break_end' => '13:00:00',
        ]
    );
    }
}