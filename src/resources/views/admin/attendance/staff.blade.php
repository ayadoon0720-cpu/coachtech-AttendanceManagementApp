@extends('admin.layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/staff_attendance.css') }}">
@endsection

@section('content')

<div class="staff-attendance-container">

    <h2 class="page-title">
        {{ $user->name }}さんの勤怠
    </h2>

    <div class="month-navigation">

        <a
            href="{{ route('admin.attendance.staff', [
                'id' => $user->id,
                'month' => $currentMonth->copy()->subMonth()->format('Y-m')
            ]) }}"
            class="month-link"
        >
            ← 前月
        </a>

        <div class="month-display">

            <img
                src="{{ asset('img/calendar.png') }}"
                class="calendar-icon"
            >

            {{ $currentMonth->format('Y/m') }}
        </div>

        <a
            href="{{ route('admin.attendance.staff', [
                'id' => $user->id,
                'month' => $currentMonth->copy()->addMonth()->format('Y-m')
            ]) }}"
            class="month-link"
        >
            翌月 →
        </a>

    </div>

    <table class="attendance-table">

        <tr>
            <th>日付</th>
            <th>出勤</th>
            <th>退勤</th>
            <th>休憩</th>
            <th>合計</th>
            <th>詳細</th>
        </tr>

        @foreach($dates as $item)

            @php
                $attendance = $item['attendance'];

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

                    $workMinutes = 0;

                    if ($attendance->clock_in && $attendance->clock_out) {

                        $workMinutes =
                            \Carbon\Carbon::parse($attendance->clock_in)
                                ->diffInMinutes(
                                    \Carbon\Carbon::parse($attendance->clock_out)
                                ) - $breakMinutes;
                    }
                }
            @endphp

            <tr>

                <td>
                    {{ $item['date']->format('m/d') }}
                    ({{ ['日','月','火','水','木','金','土'][$item['date']->dayOfWeek] }})
                </td>

                <td>
                    {{ $attendance && $attendance->clock_in
                        ? \Carbon\Carbon::parse($attendance->clock_in)->format('H:i')
                        : '' }}
                </td>

                <td>
                    {{ $attendance && $attendance->clock_out
                        ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i')
                        : '' }}
                </td>

                <td>
                    {{ $attendance
                        ? floor($breakMinutes / 60) . ':' . str_pad($breakMinutes % 60, 2, '0', STR_PAD_LEFT)
                        : '' }}
                </td>

                <td>
                    {{ $attendance
                        ? floor($workMinutes / 60) . ':' . str_pad($workMinutes % 60, 2, '0', STR_PAD_LEFT)
                        : '' }}
                </td>

                <td>

                    @if($attendance)

                        <a
                            href="{{ route('admin.attendance.show', $attendance->id) }}"
                            class="detail-link"
                        >
                            詳細
                        </a>

                    @endif

                </td>

            </tr>

        @endforeach

    </table>

    <div class="csv-button-area">

        <a
            href="{{ route('admin.attendance.staff.csv', [
                'id' => $user->id,
                'month' => $currentMonth->format('Y-m')
            ]) }}"
            class="csv-button"
        >
            CSV出力
        </a>

    </div>

</div>

@endsection