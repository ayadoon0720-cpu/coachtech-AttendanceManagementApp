<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Database\Eloquent\Factories\Factory;

class StampCorrectionRequestFactory extends Factory
{
    public function definition()
    {
        return [
            'user_id' => User::factory(),

            'attendance_id' => Attendance::factory(),

            'requested_clock_in' => '09:00:00',

            'requested_clock_out' => '18:00:00',

            'note' => 'テスト用修正申請',

            'status' => 'pending',
        ];
    }
}