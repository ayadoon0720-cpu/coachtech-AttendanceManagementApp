<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StampCorrectionListTest extends TestCase
{
    use RefreshDatabase;

    public function test_stamp_correction_list_is_displayed()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get('/stamp_correction_request/list');

        $response->assertStatus(200);
        $response->assertSee('申請一覧');
    }

    public function test_pending_request_is_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $user = User::factory()->create();

    $attendance = \App\Models\Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    \App\Models\StampCorrectionRequest::create([
        'user_id' => $user->id,
        'attendance_id' => $attendance->id,
        'requested_clock_in' => '09:00:00',
        'requested_clock_out' => '18:00:00',
        'note' => '遅延',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($admin)
        ->get('/stamp_correction_request/list');

    $response->assertStatus(200);
    $response->assertSee('承認待ち');
    }

    public function test_approved_request_is_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->actingAs($admin)
        ->get('/stamp_correction_request/list?status=approved');

    $response->assertStatus(200);
    }
}