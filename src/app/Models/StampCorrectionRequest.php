<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StampCorrectionRequest extends Model
{
    use HasFactory;

    protected $table = 'stamp_correction_requests';

    protected $fillable = [
        'user_id',
        'attendance_id',
        'requested_clock_in',
        'requested_clock_out',
        'note',
        'status',
    ];

    // ユーザー（多対1）
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 勤怠（多対1）
    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    // 修正申請の休憩（1対多）
    public function correctionRequestBreaks()
    {
    return $this->hasMany(
        CorrectionRequestBreak::class,
        'stamp_correction_request_id'
    );
    }
}