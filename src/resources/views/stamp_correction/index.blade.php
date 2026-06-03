@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/stamp_correction.css') }}">
@endsection

@section('content')
<div class="container">

    <h2>申請一覧</h2>

    <!-- タブ -->
    <div class="tabs">
        <button class="tab active" data-tab="pending">承認待ち</button>
        <button class="tab" data-tab="approved">承認済み</button>
    </div>

    <!-- 承認待ち -->
    <div class="tab-content active" id="pending">
        <table>
            <thead>
                <tr>
                    <th>状態</th>
                    <th>名前</th>
                    <th>対象日時</th>
                    <th>申請理由</th>
                    <th>申請日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingRequests as $req)
                <tr>
                    <td>承認待ち</td>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($req->attendance->date)->format('Y/m/d') }}</td>
                    <td>{{ $req->note }}</td>
                    <td>{{ $req->created_at->format('Y/m/d') }}</td>
                    <td>
                        <a href="{{ route('attendance.show', $req->attendance->id) }}?pending=1">詳細</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- 承認済み -->
    <div class="tab-content" id="approved">
        <table>
            <thead>
                <tr>
                    <th>状態</th>
                    <th>名前</th>
                    <th>対象日時</th>
                    <th>申請理由</th>
                    <th>申請日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($approvedRequests as $req)
                <tr>
                    <td>承認済み</td>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($req->attendance->date)->format('Y/m/d') }}</td>
                    <td>{{ $req->note }}</td>
                    <td>{{ $req->created_at->format('Y/m/d') }}</td>
                    <td>
                        <a href="{{ route('attendance.show', $req->attendance->id) }}?request={{ $req->id }}">詳細</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<script>
document.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', () => {

        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        document.getElementById(tab.dataset.tab).classList.add('active');
    });
});
</script>

@endsection