<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttendanceDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_attendance_detail()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($admin)
            ->get("/admin/attendance/{$attendance->id}");

        $response->assertStatus(200);
        $response->assertSee('勤怠詳細');
    }

    public function test_admin_can_see_attendance_data()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $user = User::factory()->create();

    $attendance = Attendance::factory()->create([
        'user_id' => $user->id,
        'clock_in' => '09:00:00',
        'clock_out' => '18:00:00',
    ]);

    $response = $this->actingAs($admin)
        ->get("/admin/attendance/{$attendance->id}");

    $response->assertStatus(200);

    $response->assertSee($user->name);
    $response->assertSee('09:00');
    $response->assertSee('18:00');
    }

    public function test_note_is_required()
    {
    $admin = \App\Models\User::factory()->create(['role' => 'admin']);

    $attendance = \App\Models\Attendance::factory()->create();

    $response = $this->actingAs($admin)
        ->post("/admin/attendance/{$attendance->id}/update", [
            'note' => '',
        ]);

    $response->assertSessionHasErrors(['note']);
    }

    public function test_clock_in_must_be_before_clock_out()
    {
    $admin = \App\Models\User::factory()->create(['role' => 'admin']);

    $attendance = \App\Models\Attendance::factory()->create();

    $response = $this->actingAs($admin)
        ->post("/admin/attendance/{$attendance->id}/update", [
            'clock_in' => '18:00:00',
            'clock_out' => '09:00:00',
            'note' => 'test',
        ]);

    $response->assertSessionHasErrors();
    }

    public function test_break_start_must_be_before_clock_out()
    {
    $admin = \App\Models\User::factory()->create(['role' => 'admin']);

    $attendance = \App\Models\Attendance::factory()->create();

    $response = $this->actingAs($admin)
        ->post("/admin/attendance/{$attendance->id}/update", [
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
            'break_start' => '19:00:00',
            'note' => 'test',
        ]);

    $response->assertSessionHasErrors();
    }

    public function test_break_end_must_be_before_clock_out()
    {
    $admin = \App\Models\User::factory()->create(['role' => 'admin']);

    $attendance = \App\Models\Attendance::factory()->create();

    $response = $this->actingAs($admin)
        ->post("/admin/attendance/{$attendance->id}/update", [
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
            'break_end' => '19:00:00',
            'note' => 'test',
        ]);

    $response->assertSessionHasErrors();
    }
}