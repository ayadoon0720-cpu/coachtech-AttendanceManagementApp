<?php

namespace Tests\Feature\Attendance;

use App\Models\User;
use App\Models\Attendance;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ClockOutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_clock_out()
    {
        $user = User::factory()->create();

        Attendance::create([
            'user_id' => $user->id,
            'date' => today(),
            'clock_in' => now(),
        ]);

        $this->actingAs($user)
            ->post('/attendance', [
                'action' => 'clock_out',
            ]);

        $this->assertDatabaseMissing('attendances', [
            'user_id' => $user->id,
            'clock_out' => null,
        ]);
    }
}
