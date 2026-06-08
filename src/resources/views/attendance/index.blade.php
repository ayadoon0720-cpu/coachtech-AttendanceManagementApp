@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendancelist.css') }}">
@endsection

@section('content')
<div class="container">

    <h1>勤怠一覧</h1>

    <!-- 月切り替え -->
    <div class="month-nav">

        <a href="{{ url('/attendance/list?month=' . $currentMonth->copy()->subMonth()->format('Y-m')) }}" class="prev">
            ← 前月</a>

        <div class="month-center">
            <img src="{{ asset('img/calendar.png') }}" class="calendar-icon">
        <span>{{ $currentMonth->format('Y/m') }}</span>
        </div>

        <a href="{{ url('/attendance/list?month=' . $currentMonth->copy()->addMonth()->format('Y-m')) }}" class="next">翌月 →
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>日付</th>
                <th>出勤</th>
                <th>退勤</th>
                <th>休憩</th>
                <th>合計</th>
                <th>詳細</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dates as $date)
                @php
                    $key = $date->format('Y-m-d');
                    $attendance = $attendances[$key] ?? null;

                    $breakMinutes = 0;

                    if ($attendance) {
                        foreach ($attendance->breaks as $break) {
                            $start = \Carbon\Carbon::parse($break->break_start);
                            $end = \Carbon\Carbon::parse($break->break_end);
                            $breakMinutes += $end->diffInMinutes($start);
                        }
                    }

                    $workMinutes = 0;
                    if ($attendance && $attendance->clock_in && $attendance->clock_out) {
                        $workMinutes = \Carbon\Carbon::parse($attendance->clock_out)
                            ->diffInMinutes(\Carbon\Carbon::parse($attendance->clock_in)) - $breakMinutes;
                    }
                @endphp

                <tr>
                    <td>{{ $date->isoFormat('MM/DD(ddd)') }}</td>

                    <td>{{ $attendance && $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('H:i') : '' }}</td>
                    <td>{{ $attendance && $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i') : '' }}</td>

                    <td>
                        @if ($breakMinutes)
                            {{ floor($breakMinutes / 60) }}:{{ str_pad($breakMinutes % 60, 2, '0', STR_PAD_LEFT) }}
                        @endif
                    </td>

                    <td>
                        @if ($workMinutes)
                            {{ floor($workMinutes / 60) }}:{{ str_pad($workMinutes % 60, 2, '0', STR_PAD_LEFT) }}
                        @endif
                    </td>

                    <td>
                        @if ($attendance)
                            <a href="{{ route('attendance.show', $attendance->id) }}">詳細</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection