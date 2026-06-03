<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttendanceListTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_attendance_list_is_displayed()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get('/admin/attendance/list');

        $response->assertStatus(200);
        $response->assertSee('勤怠');
    }

    public function test_user_name_is_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $user = User::factory()->create([
        'name' => '山田太郎',
    ]);

    \App\Models\Attendance::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/list');

    $response->assertStatus(200);
    $response->assertSee('山田太郎');
    }

    public function test_all_users_attendance_are_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    Attendance::factory()->create([
        'user_id' => $user1->id,
    ]);

    Attendance::factory()->create([
        'user_id' => $user2->id,
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/list');

    $response->assertSee($user1->name);
    $response->assertSee($user2->name);
    }

    public function test_current_date_is_displayed()
    {
    $admin = \App\Models\User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/list');

    $response->assertStatus(200);
    $response->assertSee(now()->format('Y/m/d'));
    }

    public function test_previous_day_can_be_displayed()
    {
    $admin = \App\Models\User::factory()->create([
        'role' => 'admin',
    ]);

    $prev = now()->subDay()->format('Y-m-d');

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/list?date=' . $prev);

    $response->assertStatus(200);
    }

    public function test_next_day_can_be_displayed()
    {
    $admin = \App\Models\User::factory()->create([
        'role' => 'admin',
    ]);

    $next = now()->addDay()->format('Y-m-d');

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/list?date=' . $next);

    $response->assertStatus(200);
    }
}
