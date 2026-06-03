<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StampCorrectionRequest;
use App\Models\StampCorrectionRequest as StampCorrectionRequestModel;
use App\Models\CorrectionRequestBreak;
use App\Models\Attendance;
use App\Models\AttendanceBreak;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 表示月（デフォルト：今月）
        $month = $request->input('month', now()->format('Y-m'));
        $currentMonth = Carbon::createFromFormat('Y-m', $month);

        // 月の開始・終了
        $start = $currentMonth->copy()->startOfMonth();
        $end   = $currentMonth->copy()->endOfMonth();

        // 勤怠取得（自分のみ）
        $attendances = Attendance::with('breaks')
            ->where('user_id', $user->id)
            ->whereBetween('date', [$start, $end])
            ->orderBy('date')
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->date)->format('Y-m-d');
            });

        // 月の日数分ループ用
        $dates = [];
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            $dates[] = $date->copy();
        }

        return view('attendance.index', compact(
            'attendances',
            'dates',
            'currentMonth'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::with('breaks')
            ->where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $status = $this->getStatus($attendance);

        return view('attendance.create', compact('attendance', 'status'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::firstOrCreate([
                'user_id' => $user->id,
                'date' => $today,
        ]);

        switch ($request->action) {

        // 出勤
        case 'clock_in':
        if (!$attendance->clock_in) {
            $attendance->update([
                'clock_in' => now()
            ]);
        }
        break;

        // 退勤
        case 'clock_out':
        if (!$attendance->clock_out) {
            $attendance->update([
                'clock_out' => now()
            ]);
        }
        break;

        // 休憩入
        case 'break_start':
            AttendanceBreak::create([
                'attendance_id' => $attendance->id,
                'break_start' => now(),
            ]);
            break;

        // 休憩戻
        case 'break_end':
            $break = AttendanceBreak::where('attendance_id', $attendance->id)->whereNull('break_end')->latest()->first();

            if ($break) {
               $break->update(['break_end' => now()]);
            }
            break;
        }

        return redirect('/attendance');
    }

    private function getStatus($attendance)
    {
        if (!$attendance || !$attendance->clock_in) {
            return '勤務外';
        }

        if ($attendance->clock_out) {
            return '退勤済';
        }

        $latestBreak = $attendance->breaks()->latest()->first();

        if ($latestBreak && !$latestBreak->break_end) {
            return '休憩中';
        }

        return '出勤中';
    }

    public function show(Request $request, $id)
    {
    $attendance = Attendance::with([
        'user',
        'breaks'
    ])->findOrFail($id);

    $pendingRequest = $attendance->stampCorrectionRequests()
    ->where('status', 'pending')
    ->latest()
    ->first();

    // 自分のデータかチェック
    if ($attendance->user_id !== auth()->id()) {
        abort(403);
    }

    // URLパラメータ優先（←これが重要）
    if ($request->query('pending') == 1) {
        $isPending = true;
    } else {
        // DBで判定
        $isPending = $attendance->stampCorrectionRequests()
            ->where('status', 'pending')
            ->exists();
    }

    return view('attendance.show', compact('attendance', 'isPending', 'pendingRequest'));
    }

    public function requestCorrection(StampCorrectionRequest $request, $id)
    {
    $attendance = Attendance::findOrFail($id);

    DB::transaction(function () use ($request, $attendance) {

        $correction = StampCorrectionRequestModel::create([
            'user_id' => auth()->id(),
            'attendance_id' => $attendance->id,
            'requested_clock_in' => $request->requested_clock_in,
            'requested_clock_out' => $request->requested_clock_out,
            'note' => $request->note,
            'status' => 'pending',
        ]);

        if ($request->has('breaks')) {

       foreach ($request->breaks as $break) {

        // 空の休憩は保存しない
        if (
            empty($break['break_start']) &&
            empty($break['break_end'])
        ) {
            continue;
        }

        CorrectionRequestBreak::create([
            'stamp_correction_request_id' => $correction->id,
            'break_start' => $break['break_start'],
            'break_end' => $break['break_end'],
        ]);
       }
       }
    });

    return redirect()->route('stamp_correction.index');
    }
}