@extends('admin.layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/attendancelist.css') }}">
@endsection

@section('content')
<div class="container">
    <h2 class="title">
        {{ $date->format('Y年n月j日') }}の勤怠
    </h2>

    {{-- 日付ナビ --}}
    <div class="date-nav">
        <a href="{{ url('/admin/attendance/list?date=' . $date->copy()->subDay()->toDateString()) }}" class="prev">
            ← 前日
        </a>

        <div class="month-center">
            <img src="{{ asset('img/calendar.png') }}" class="calendar-icon">
            <span>{{ $date->format('Y/m/d') }}</span>
        </div>

        <a href="{{ url('/admin/attendance/list?date=' . $date->copy()->addDay()->toDateString()) }}" class="next">
            翌日 →
        </a>
    </div>

    <table class="attendance-table">
        <thead>
            <tr>
                <th>名前</th>
                <th>出勤</th>
                <th>退勤</th>
                <th>休憩</th>
                <th>合計</th>
                <th>詳細</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
                @php
                    $attendance = $attendances[$user->id] ?? null;

                    // 時間表示を H:i に変換
                    $clockIn = $attendance && $attendance->clock_in
                        ? \Carbon\Carbon::parse($attendance->clock_in)->format('H:i')
                        : '';

                    $clockOut = $attendance && $attendance->clock_out
                        ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i')
                        : '';

                    // 休憩合計（分）
                    $breakMinutes = 0;

                    if ($attendance) {
                        foreach ($attendance->breaks as $break) {
                            if ($break->break_start && $break->break_end) {
                                $breakMinutes +=
                                    \Carbon\Carbon::parse($break->break_start)
                                        ->diffInMinutes(
                                            \Carbon\Carbon::parse($break->break_end)
                                        );
                            }
                        }
                    }

                    // 休憩表示
                    $breakTime = $breakMinutes
                        ? sprintf('%02d:%02d', floor($breakMinutes / 60), $breakMinutes % 60)
                        : '';

                    // 勤務合計
                    $total = '';

                    if ($attendance && $attendance->clock_in && $attendance->clock_out) {

                        $workMinutes =
                            \Carbon\Carbon::parse($attendance->clock_in)
                                ->diffInMinutes(
                                    \Carbon\Carbon::parse($attendance->clock_out)
                                ) - $breakMinutes;

                        $total = sprintf(
                            '%02d:%02d',
                            floor($workMinutes / 60),
                            $workMinutes % 60
                        );
                    }
                @endphp

                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $clockIn }}</td>
                    <td>{{ $clockOut }}</td>
                    <td>{{ $breakTime }}</td>
                    <td>{{ $total }}</td>

                    <td>
                        @if ($attendance)
                            <a href="{{ url('/admin/attendance/' . $attendance->id) }}">
                                詳細
                            </a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection