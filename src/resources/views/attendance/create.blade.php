@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
@endsection

@section('content')
<div class="attendance">

    <div class="status">
        {{ $status }}
    </div>

    <div class="date">
        {{ now()->isoFormat('YYYY年M月D日（ddd）') }}
    </div>

    <div class="time">
        {{ now()->format('H:i') }}
    </div>

    <form method="POST" action="/attendance">
        @csrf

        @if($status === '勤務外')
            <button name="action" value="clock_in">出勤</button>

        @elseif($status === '出勤中')
            <button name="action" value="clock_out">退勤</button>
            <button name="action" value="break_start">休憩入</button>

        @elseif($status === '休憩中')
            <button name="action" value="break_end">休憩戻</button>

        @elseif($status === '退勤済')
            <p class="message">お疲れ様でした。</p>
        @endif

    </form>

</div>
@endsection