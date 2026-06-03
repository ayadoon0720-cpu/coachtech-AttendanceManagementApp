<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\AttendanceBreak;
use App\Models\StampCorrectionRequest as StampCorrectionRequestModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Requests\StampCorrectionRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // 日付取得（なければ今日）
        $date = $request->input('date')
            ? Carbon::parse($request->input('date'))
            : Carbon::today();

        // 全ユーザー取得
        $users = User::where('role', '!=', 'admin')->get();

        // 指定日の勤怠取得
        $attendances = Attendance::with('breaks')
            ->whereDate('date', $date)
            ->get()
            ->keyBy('user_id');

        return view('admin.attendance.index', compact('users', 'attendances', 'date'));
    }

     // 詳細画面表示
    public function show($id)
    {
        $attendance = Attendance::with(['user', 'breaks'])
            ->findOrFail($id);

        return view('admin.attendance.show', compact('attendance'));
    }

     // 修正処理
    public function update(StampCorrectionRequest $request, $id)
    {

    $attendance = Attendance::with('breaks')
        ->findOrFail($id);

    // 承認待ち確認
    $pendingRequest = $attendance->stampCorrectionRequests()
        ->where('status', 'pending')
        ->exists();

    if ($pendingRequest) {

        return back()->with(
            'error',
            '承認待ちのため修正はできません。'
        );
    }

    // 修正申請を作成
    StampCorrectionRequestModel::create([

        'user_id' => $attendance->user_id,

        'attendance_id' => $attendance->id,

        'requested_clock_in' => $request->requested_clock_in,

        'requested_clock_out' => $request->requested_clock_out,

        'note' => $request->note,

        'status' => 'pending',
    ]);

    return redirect()
        ->route('admin.attendance.show', $attendance->id);
    }

     // スタッフ別勤怠一覧
    public function staffAttendances(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // 表示月
        $currentMonth = $request->month
            ? Carbon::parse($request->month)
            : Carbon::now();

        // 月初・月末
        $startOfMonth = $currentMonth->copy()->startOfMonth();
        $endOfMonth = $currentMonth->copy()->endOfMonth();

        // その月の日付一覧
        $dates = [];
        $date = $startOfMonth->copy();

        while ($date <= $endOfMonth) {

            $attendance = Attendance::with('breaks')
                ->where('user_id', $user->id)
                ->whereDate('date', $date->format('Y-m-d'))
                ->first();

            $dates[] = [
                'date' => $date->copy(),
                'attendance' => $attendance,
            ];

            $date->addDay();
        }

        return view('admin.attendance.staff', compact(
            'user',
            'dates',
            'currentMonth'
        ));
    }

     // CSV出力
    public function exportCsv(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $currentMonth = $request->month
            ? Carbon::parse($request->month)
            : Carbon::now();

        $attendances = Attendance::with('breaks')
            ->where('user_id', $user->id)
            ->whereYear('date', $currentMonth->year)
            ->whereMonth('date', $currentMonth->month)
            ->get();

        $response = new StreamedResponse(function () use ($attendances) {

            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                '日付',
                '出勤',
                '退勤',
                '休憩',
                '合計'
            ]);

            foreach ($attendances as $attendance) {

                $breakMinutes = 0;

                foreach ($attendance->breaks as $break) {

                    if ($break->break_start && $break->break_end) {

                        $breakMinutes += Carbon::parse($break->break_start)
                            ->diffInMinutes(Carbon::parse($break->break_end));
                    }
                }

                $workMinutes = 0;

                if ($attendance->clock_in && $attendance->clock_out) {

                    $workMinutes =
                        Carbon::parse($attendance->clock_in)
                            ->diffInMinutes(Carbon::parse($attendance->clock_out))
                        - $breakMinutes;
                }

                fputcsv($handle, [
                    Carbon::parse($attendance->date)->format('m/d'),
                    $attendance->clock_in
                        ? Carbon::parse($attendance->clock_in)->format('H:i')
                        : '',
                    $attendance->clock_out
                        ? Carbon::parse($attendance->clock_out)->format('H:i')
                        : '',
                    floor($breakMinutes / 60) . ':' . str_pad($breakMinutes % 60, 2, '0', STR_PAD_LEFT),
                    floor($workMinutes / 60) . ':' . str_pad($workMinutes % 60, 2, '0', STR_PAD_LEFT),
                ]);
            }

            fclose($handle);

        });

        $fileName = $user->name . '_' . $currentMonth->format('Y_m') . '.csv';

        $response->headers->set(
            'Content-Type',
            'text/csv'
        );

        $response->headers->set(
            'Content-Disposition',
            'attachment; filename="' . $fileName . '"'
        );

        return $response;
    }
}