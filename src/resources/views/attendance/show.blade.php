@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')
<div class="container">

    <h1>勤怠詳細</h1>

@if ($errors->any())
    <div>
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li class="error-item">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form method="POST" action="{{ route('attendance.request', $attendance->id) }}">
        @csrf

        <div class="detail-card">

    <div class="row">
        <div class="label">名前</div>
        <div class="value flex name">{{ $attendance->user->name }}</div>
    </div>

    <div class="row">
        <div class="label">日付</div>
        <div class="value flex date-value">
            <span>{{ \Carbon\Carbon::parse($attendance->date)->format('Y年') }}</span>
            <span>{{ \Carbon\Carbon::parse($attendance->date)->format('n月j日') }}</span>
        </div>
    </div>

    <div class="row">
        <div class="label">出勤・退勤</div>
        <div class="value flex">
        @if($isPending)
          <span class="readonly-time">{{ \Carbon\Carbon::parse($pendingRequest->requested_clock_in ?? $attendance->clock_in)->format('H:i') }}
          </span>
        @else
          <input type="time" class="edit-time" name="requested_clock_in" value="{{ old('requested_clock_in', optional($pendingRequest)->requested_clock_in ? \Carbon\Carbon::parse($pendingRequest->requested_clock_in)->format('H:i') : \Carbon\Carbon::parse($attendance->clock_in)->format('H:i')) }}">
         @endif

            <span class="wave">〜</span>

        @if($isPending)
           <span class="readonly-time"> {{ \Carbon\Carbon::parse($pendingRequest->requested_clock_out ?? $attendance->clock_out)->format('H:i') }}
           </span>
        @else
           <input type="time" class="edit-time" name="requested_clock_out" value="{{ old('requested_clock_out', optional($pendingRequest)->requested_clock_out ? \Carbon\Carbon::parse($pendingRequest->requested_clock_out)->format('H:i') : \Carbon\Carbon::parse($attendance->clock_out)->format('H:i')) }}">
        @endif
        </div>
    </div>

    @foreach($attendance->breaks as $i => $break)
    <div class="row">
       <div class="label">{{ $i === 0 ? '休憩' : '休憩' . ($i + 1) }}</div>
       <div class="value flex">
       @if($isPending)
       <span class="readonly-time">
        {{ \Carbon\Carbon::parse($break->break_start)->format('H:i') }}
       </span>

       <span class="wave">〜</span>

       <span class="readonly-time">
        {{ \Carbon\Carbon::parse($break->break_end)->format('H:i') }}
       </span>
       @else

       <input type="time" class="edit-time" name="breaks[{{ $i }}][break_start]" value="{{ \Carbon\Carbon::parse($break->break_start)->format('H:i') }}">

       <span class="wave">〜</span>

       <input type="time" class="edit-time" name="breaks[{{ $i }}][break_end]" value="{{ \Carbon\Carbon::parse($break->break_end)->format('H:i') }}">
       @endif
       </div>
    </div>
    @endforeach

    @if(!$isPending)
    <div class="row">
      <div class="label">休憩{{ count($attendance->breaks) + 1 }}
      </div>
      <div class="value flex">
        <input type="time" class="edit-time" name="breaks[new][break_start]">

        <span class="wave">〜</span>

        <input type="time" class="edit-time" name="breaks[new][break_end]">
      </div>
    </div>
    @endif

            
    <div class="row">
        <div class="label">備考</div>
        <div class="value">
            <textarea class="{{ $isPending ? 'readonly-textarea' : 'edit-textarea' }}" name="note">{{ old('note', $pendingRequest->note ?? '') }}</textarea>
        </div>
    </div>

</div>

       @if($isPending)
        <p class="error">※承認待ちのため修正はできません。</p>
       @endif

        @if(!$isPending)
            <button type="submit" class="btn">修正</button>
        @endif

    </form>
</div>

@endsection