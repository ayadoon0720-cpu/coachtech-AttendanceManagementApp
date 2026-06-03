<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttendanceBreak extends Model
{
    use HasFactory;

    protected $table = 'attendance_breaks';

    protected $fillable = [
        'attendance_id',
        'break_start',
        'break_end',
    ];

    // 勤怠（多対1）
    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }
}