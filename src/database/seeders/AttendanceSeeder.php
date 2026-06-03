<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        // 対象ユーザー（id2〜5）
        $users = DB::table('users')
            ->whereIn('id', [2, 3, 4, 5])
            ->get();

        // 期間（2026年4月〜6月）
        $start = Carbon::create(2026, 4, 1);
        $end   = Carbon::create(2026, 6, 12);

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {

            // 土日スキップ
            if ($date->isWeekend()) {
                continue;
            }

            foreach ($users as $user) {

                // 勤怠作成
                $attendanceId = DB::table('attendances')->insertGetId([
                    'user_id'    => $user->id,
                    'date'       => $date->toDateString(),
                    'clock_in'   => '09:00:00',
                    'clock_out'  => '17:00:00',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // ユーザーごとの休憩
                $breaks = [];

                if ($user->id == 2) {
                    $breaks[] = ['12:00:00', '13:00:00'];
                }

                if ($user->id == 3) {
                    $breaks[] = ['12:30:00', '13:30:00'];
                }

                if ($user->id == 4) {
                    $breaks[] = ['11:30:00', '12:30:00'];
                }

                if ($user->id == 5) {
                    $breaks[] = ['12:30:00', '13:00:00'];
                    $breaks[] = ['15:00:00', '15:30:00'];
                }

                // 休憩登録
                foreach ($breaks as $break) {
                    DB::table('attendance_breaks')->insert([
                        'attendance_id' => $attendanceId,
                        'break_start'   => $break[0],
                        'break_end'     => $break[1],
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }
            }
        }
    }
}