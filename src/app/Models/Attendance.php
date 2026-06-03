<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
    ];

    // ユーザー（多対1）
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 休憩（1対多）
    public function breaks()
    {
        return $this->hasMany(AttendanceBreak::class);
    }

    // 修正申請（1対多）
    public function stampCorrectionRequests()
    {
    return $this->hasMany(StampCorrectionRequest::class);
    }
}