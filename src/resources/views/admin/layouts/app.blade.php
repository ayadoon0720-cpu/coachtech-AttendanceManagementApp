<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>勤怠管理アプリ</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/commons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('css')
</head>

<body>
<header class="header">
    <div class="header-inner">

        <div class="logo">
         <img src="{{ asset('img/logo.png') }}" alt="ロゴ">
        </div>

        <nav class="nav">
            <a href="/admin/attendance/list">勤怠一覧</a>
            <a href="/admin/staff/list">スタッフ一覧</a>
            <a href="/stamp_correction_request/list">申請一覧</a>

            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
        </nav>

        <form id="logout-form" method="POST" action="/logout" style="display:none;">
            @csrf
        </form>

    </div>
</header>

<main class="main">
    @yield('content')
</main>

</body>
</html>

