<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StaffListTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_list_is_displayed()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'テスト太郎',
            'role' => 'user',
        ]);

        $response = $this->actingAs($admin)
            ->get('/admin/staff/list');

        $response->assertStatus(200);

        $response->assertSee('スタッフ一覧');
        $response->assertSee('テスト太郎');
    }

    public function test_email_is_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    User::factory()->create([
        'name' => 'テストユーザー',
        'email' => 'test@example.com',
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/staff/list');

    $response->assertSee('test@example.com');
    }

    public function test_staff_name_is_displayed()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $staff = User::factory()->create([
        'name' => 'テスト太郎',
        'role' => 'user',
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/staff/list');

    $response->assertStatus(200);
    $response->assertSee('テスト太郎');
    }
}
