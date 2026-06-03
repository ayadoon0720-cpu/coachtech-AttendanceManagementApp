@extends('admin.layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/approve.css') }}">
@endsection

@section('content')

<div class="attendance-detail-container">

    <h2 class="page-title">勤怠詳細</h2>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <table class="attendance-table">

        <tr>
            <th>名前</th>
            <td class="name-value">
                {{ $requestData->user->name }}
            </td>
        </tr>

        <tr>
            <th>日付</th>

            <td class="date-row">
                <span class="year">
                    {{ \Carbon\Carbon::parse($requestData->attendance->date)->format('Y年') }}
                </span>

                <span>
                    {{ \Carbon\Carbon::parse($requestData->attendance->date)->format('n月j日') }}
                </span>
            </td>
        </tr>

        <tr>
            <th>出勤・退勤</th>

            <td class="time-row">

                {{ substr($requestData->requested_clock_in, 0, 5) }}

                <span class="wave">〜</span>

                {{ substr($requestData->requested_clock_out, 0, 5) }}

            </td>
        </tr>

        @foreach($requestData->correctionRequestBreaks as $index => $break)

            <tr>
                <th>
                    {{ $index == 0 ? '休憩' : '休憩' . ($index + 1) }}
                </th>

                <td class="time-row">

                    {{ substr($break->break_start, 0, 5) }}

                    <span class="wave">〜</span>

                    {{ substr($break->break_end, 0, 5) }}

                </td>
            </tr>

        @endforeach

        <tr>
            <th>備考</th>

            <td class="note-text">
                {{ $requestData->note }}
            </td>
        </tr>

    </table>

    <div class="button-area">

        @if($requestData->status === 'pending')

            <form
                action="{{ route('admin.stamp_correction.approve', $requestData->id) }}"
                method="POST"
            >
                @csrf

                <button type="submit" class="edit-button">
                    承認
                </button>

            </form>

        @else

            <button class="approved-button" disabled>
                承認済み
            </button>

        @endif

    </div>

</div>

@endsection