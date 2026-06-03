@extends('admin.layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/detail.css') }}">
@endsection

@section('content')

<div class="attendance-detail-container">

    <h2 class="page-title">勤怠詳細</h2>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
    <div class="error-message">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    @php
        $isPending = $attendance->stampCorrectionRequests()
            ->where('status', 'pending')
            ->exists();
    @endphp

    @if($isPending)
        <div class="pending-message">
            承認待ちのため修正はできません。
        </div>
    @endif

    <form
        action="{{ route('admin.attendance.update', $attendance->id) }}"
        method="POST"
    >
        @csrf

        <table class="attendance-table">

            <tr>
                <th>名前</th>
                <td class="name-value">{{ $attendance->user->name }}</td>
            </tr>

            <tr>
                <th>日付</th>
                <td class="date-row">
                    <span class="year">
                    {{ \Carbon\Carbon::parse($attendance->date)->format('Y年') }}
                    </span>
                    <span>
                    {{ \Carbon\Carbon::parse($attendance->date)->format('n月j日') }}
                    </span>
                </td>
            </tr>

            <tr>
                <th>出勤・退勤</th>
                <td class="time-row">

                    <input
                        type="time"
                        name="requested_clock_in"
                        value="{{ old('clock_in', substr($attendance->clock_in,0,5)) }}"
                        {{ $isPending ? 'disabled' : '' }}
                    >

                    <span class="wave">〜</span>

                    <input
                        type="time"
                        name="requested_clock_out"
                        value="{{ old('clock_out', substr($attendance->clock_out,0,5)) }}"
                        {{ $isPending ? 'disabled' : '' }}
                    >
                </td>
            </tr>

            @for($i = 0; $i < 2; $i++)

                <tr>
                    <th>
                        {{ $i == 0 ? '休憩' : '休憩'.($i + 1) }}
                    </th>

                    <td class="time-row">

                        <input
                            type="time"
                            name="breaks[{{ $i }}][break_start]"
                            value="{{ old('breaks.'.$i.'.break_start', isset($attendance->breaks[$i]) ? substr($attendance->breaks[$i]->break_start,0,5) : '') }}"
                            {{ $isPending ? 'disabled' : '' }}
                        >

                        <span class="wave">〜</span>

                        <input
                            type="time"
                            name="breaks[{{ $i }}][break_end]"
                            value="{{ old('breaks.'.$i.'.break_end', isset($attendance->breaks[$i]) ? substr($attendance->breaks[$i]->break_end,0,5) : '') }}"
                            {{ $isPending ? 'disabled' : '' }}
                        >
                    </td>
                </tr>

            @endfor

            <tr>
                <th>備考</th>

                <td>
                    <textarea
                        name="note"
                        {{ $isPending ? 'disabled' : '' }}
                    >{{ old('note', $attendance->note) }}</textarea>
                </td>
            </tr>

        </table>

        @unless($isPending)
            <div class="button-area">
                <button type="submit" class="edit-button">
                    修正
                </button>
            </div>
        @endunless

    </form>

</div>

@endsection