<?php

namespace Tests\Feature\Attendance;

use App\Models\User;
use App\Models\Attendance;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ClockInTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_clock_in()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/attendance', [
                'action' => 'clock_in',
            ]);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_clock_in_twice()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    Attendance::factory()->create([
        'user_id' => $user->id,
        'date' => today(),
        'clock_in' => '09:00:00',
        'clock_out' => '18:00:00',
    ]);

    $response = $this->actingAs($user)
        ->get('/attendance');

    $response->assertDontSee('出勤');
    }
}