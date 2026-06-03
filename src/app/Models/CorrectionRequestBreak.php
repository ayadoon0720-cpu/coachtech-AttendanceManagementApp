<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CorrectionRequestBreak extends Model
{
    use HasFactory;

    protected $table = 'correction_request_breaks';

    protected $fillable = [
        'stamp_correction_request_id',
        'break_start',
        'break_end',
    ];

    // 修正申請（多対1）
    public function stampCorrectionRequest()
    {
        return $this->belongsTo(StampCorrectionRequest::class, 'stamp_correction_request_id');
    }
}