<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StampCorrectionController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StampCorrectionController as AdminStampCorrectionController;


Route::get('/', function () {

    $user = Auth::user();

    if ($user && $user->role === 'admin') {
        return redirect('/admin/attendance/list');
    }

    return redirect('/attendance');

})->middleware('auth');
/*
|--------------------------------------------------------------------------
| 認証不要（一般ユーザー）
|--------------------------------------------------------------------------
*/

// 会員登録
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// ログイン
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
// ログアウト
Route::post('/logout', [AuthController::class, 'logout']);

// ===============
// メール認証関連
// ===============

// 認証誘導画面
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

// 認証リンククリック時
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill(); // 認証完了
    return redirect('/attendance');
})->middleware(['auth', 'signed'])->name('verification.verify');

// 再送
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', '認証メールを再送しました');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

/*
|--------------------------------------------------------------------------
| 一般ユーザー（ログイン必須）
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // 勤怠登録（出勤・退勤・休憩）
    Route::get('/attendance', [AttendanceController::class, 'create']);
    Route::post('/attendance', [AttendanceController::class, 'store']);

    // 勤怠一覧
    Route::get('/attendance/list', [AttendanceController::class, 'index']);

    // 勤怠詳細
    Route::get('/attendance/detail/{id}', [AttendanceController::class, 'show'])
    ->name('attendance.show');
    Route::post('/attendance/request/{id}', [AttendanceController::class, 'requestCorrection'])->name('attendance.request');

    // 修正申請一覧(共通)
    Route::get('/stamp_correction_request/list', function () {

    if (auth()->user()->role === 'admin') {
        return app(\App\Http\Controllers\Admin\StampCorrectionController::class)->index();
    }

    return app(\App\Http\Controllers\StampCorrectionController::class)->index();

    })->middleware('auth')->name('stamp_correction.index');
});


/*
|--------------------------------------------------------------------------
| 管理者
|--------------------------------------------------------------------------
*/

// 管理者ログイン
Route::prefix('admin')->group(function () {
    // ログイン画面表示（GET）
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');

    // ログイン処理（POST）
    Route::post('/login', [AdminAuthController::class, 'login']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // 全ユーザー勤怠一覧
    Route::get('/attendance/list', [AdminAttendanceController::class, 'index']);

    // 勤怠詳細
    Route::get('/attendance/{id}', [AdminAttendanceController::class, 'show'])
    ->name('admin.attendance.show');

    // 修正処理
    Route::post('/attendance/{id}/update', [AdminAttendanceController::class, 'update'])
    ->name('admin.attendance.update');

    // スタッフ一覧
    Route::get('/staff/list', [StaffController::class, 'index']);

    // スタッフ別勤怠一覧
    Route::get('/attendance/staff/{id}', [AdminAttendanceController::class, 'staffAttendances'])
    ->name('admin.attendance.staff');

    // CSV出力
    Route::get('/attendance/staff/{id}/csv', [AdminAttendanceController::class, 'exportCsv'])->name('admin.attendance.staff.csv');

   // 修正申請承認画面
    Route::get(
    '/stamp_correction_request/approve/{attendance_correct_request_id}',
    [AdminStampCorrectionController::class, 'showApprove']
    )->name('admin.stamp_correction.approve.show');

   // 承認処理
    Route::post(
    '/stamp_correction_request/approve/{attendance_correct_request_id}',
    [AdminStampCorrectionController::class, 'approve']
    )->name('admin.stamp_correction.approve');
});