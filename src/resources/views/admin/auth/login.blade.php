<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coachtech勤怠管理アプリ・管理者ログイン画面</title>
    
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/commons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/login.css') }}">
</head>

<body>
   <header class="header">
     <div class="header-inner">
       <a href="/">
          <img src="{{ asset('img/logo.png') }}" alt="COACHTECH" class="logo">
       </a>
     </div>
    </header>

    <div class="auth-container">
      <h1>管理者ログイン</h1>

      <form method="POST" action="/admin/login">
        @csrf

        <label>メールアドレス</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>パスワード</label>
        <input type="password" name="password">
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        @if ($errors->has('login'))
    <div style="color:red;">
        {{ $errors->first('login') }}
    </div>
@endif

        <button type="submit" class="register-btn">管理者ログインする</button>
       </form>
    </div>
</body>

</html>