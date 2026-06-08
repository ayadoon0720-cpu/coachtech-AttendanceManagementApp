<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ログイン画面表示
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    // ログイン処理
    public function login(LoginRequest $request)
    {
        // バリデーション
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // ログイン試行
        if (Auth::attempt($request->only('email', 'password'))) {

            $request->session()->regenerate();
            // ログイン成功したユーザー取得
            $user = Auth::user();

            // roleチェック（adminじゃなければログアウト）
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->withErrors([
                    'email' => '管理者のみログインできます',
                ]);
            }

            // 管理者なら管理画面へ
            return redirect('/admin/attendance/list');
        }

        return back()->withErrors([
            'email' => 'ログイン情報が正しくありません',
        ]);
    }
}