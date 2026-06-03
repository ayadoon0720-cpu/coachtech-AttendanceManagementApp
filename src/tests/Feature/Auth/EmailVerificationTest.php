<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_page_is_displayed()
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($user)
            ->get('/email/verify');

        $response->assertStatus(200);
    }

    public function test_verified_user_can_access_verification_page()
    {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)
        ->get('/email/verify');

    $response->assertStatus(200);
    }

    public function test_verification_link_sends_email_notification()
    {
    \Illuminate\Support\Facades\Notification::fake();

    $user = \App\Models\User::factory()->create([
        'email_verified_at' => null,
    ]);

    $this->actingAs($user)
        ->post('/email/verification-notification');

    \Illuminate\Support\Facades\Notification::assertSentTo(
        [$user],
        \Illuminate\Auth\Notifications\VerifyEmail::class
    );
    }

    public function test_email_verification_redirects_to_attendance()
    {
    $user = \App\Models\User::factory()->create([
        'email_verified_at' => null,
    ]);

    Event::fake();

    $url = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]
    );

    $response = $this->actingAs($user)->get($url);

    $response->assertRedirect('/attendance');

    $this->assertNotNull($user->fresh()->email_verified_at);
    }
}