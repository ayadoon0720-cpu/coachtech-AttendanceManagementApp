<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CsvExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_can_be_exported()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($admin)
            ->get("/admin/attendance/staff/{$user->id}/csv");

        $response->assertStatus(200);

        $response->assertHeader(
            'content-type',
            'text/csv; charset=UTF-8'
        );
    }

    public function test_csv_file_is_downloaded()
    {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $staff = User::factory()->create();

    $response = $this->actingAs($admin)
        ->get('/admin/attendance/staff/' . $staff->id . '/csv');

    $response->assertStatus(200);

    $response->assertHeader(
        'content-type',
        'text/csv; charset=UTF-8'
    );
    }
}