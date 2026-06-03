<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceBreakSeeder extends Seeder
{
    public function run(): void
    {
        // 勤怠データ取得
        $attendances = DB::table('attendances')->get();

        foreach ($attendances as $attendance) {

            $clockIn  = Carbon::parse($attendance->clock_in);
            $clockOut = Carbon::parse($attendance->clock_out);

            // 勤務時間（分）
            $workMinutes = $clockOut->diffInMinutes($clockIn);

            // 2時間未満なら休憩なし
            if ($workMinutes < 120) {
                continue;
            }

            // 休憩回数（1〜2回）
            $breakCount = rand(1, 2);

            $usedTimes = []; // 重複防止用

            for ($i = 0; $i < $breakCount; $i++) {

                // 開始位置の範囲（出勤1時間後〜退勤1時間前）
                $minStart = 60;
                $maxStart = $workMinutes - 60;

                // ランダム開始（重複しないように軽く制御）
                do {
                    $startOffset = rand($minStart, $maxStart);
                } while (in_array($startOffset, $usedTimes));

                $usedTimes[] = $startOffset;

                $start = $clockIn->copy()->addMinutes($startOffset);

                // 休憩時間（30〜60分）
                $duration = rand(30, 60);
                $end = (clone $start)->addMinutes($duration);

                // 万が一はみ出たら調整
                if ($end > $clockOut) {
                    $end = $clockOut->copy()->subMinutes(1);
                }

                DB::table('attendance_breaks')->insert([
                    'attendance_id' => $attendance->id,
                    'break_start' => $start,
                    'break_end' => $end,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}