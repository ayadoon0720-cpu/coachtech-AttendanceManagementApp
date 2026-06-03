<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CorrectionRequestBreak;
use App\Models\StampCorrectionRequest;
use App\Models\Attendance;
use App\Models\AttendanceBreak;

class StampCorrectionController extends Controller
{
    public function index()
    {
        // 承認待ち
        $pendingRequests = StampCorrectionRequest::with(['user', 'attendance'])
            ->where('status', 'pending')
            ->get();

        // 承認済み
        $approvedRequests = StampCorrectionRequest::with(['user', 'attendance'])
            ->where('status', 'approved')
            ->get();

        return view('admin.stamp_correction.index', compact(
            'pendingRequests',
            'approvedRequests'
        ));
    }

    // 承認画面表示
    public function showApprove($attendance_correct_request_id)
    {
        $requestData = StampCorrectionRequest::with([
            'user',
            'attendance',
            'correctionRequestBreaks'
        ])->findOrFail($attendance_correct_request_id);

        return view(
            'admin.stamp_correction.approve',
            compact('requestData')
        );
    }

    // 承認処理
    public function approve($attendance_correct_request_id)
    {
        $requestData = StampCorrectionRequest::with([
            'attendance.breaks',
            'correctionRequestBreaks'
        ])->findOrFail($attendance_correct_request_id);

        $attendance = $requestData->attendance;

        // 勤怠更新
        $attendance->update([
            'clock_in' => $requestData->requested_clock_in,
            'clock_out' => $requestData->requested_clock_out,
            'note' => $requestData->note,
        ]);

        AttendanceBreak::where(
          'attendance_id',
          $attendance->id
        )->delete();

        foreach ($requestData->correctionRequestBreaks as $break) {

          AttendanceBreak::create([
            'attendance_id' => $attendance->id,
            'break_start' => $break->break_start,
            'break_end' => $break->break_end,
          ]);
        }
        // ステータス更新
        $requestData->update([
            'status' => 'approved',
        ]);

        return redirect()
            ->route(
                'admin.stamp_correction.approve.show',
                $requestData->id
            )
            ->with('success', '承認しました');
    }
}