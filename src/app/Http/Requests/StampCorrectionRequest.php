<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StampCorrectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'requested_clock_in' => 'required|date_format:H:i',

            'requested_clock_out' => 'required|date_format:H:i|after:requested_clock_in',

            'breaks' => 'array',

            'breaks.*.break_start' => 'nullable|date_format:H:i|required_with:breaks.*.break_end|after:requested_clock_in|before:requested_clock_out',

            'breaks.*.break_end' => 'nullable|date_format:H:i|required_with:breaks.*.break_start|after:breaks.*.break_start|before:requested_clock_out',

            'note' => 'required|string',
        ];
    }

    public function messages(): array
    {
    return [
        'requested_clock_in.required' => '出勤時間を入力してください',
        'requested_clock_in.date_format' => '出勤時間を正しく入力してください',

        'requested_clock_out.required' => '退勤時間を入力してください',
        'requested_clock_out.date_format' => '退勤時間を正しく入力してください',
        'requested_clock_out.after' => '出勤時間もしくは退勤時間が不適切な値です',

        'breaks.*.break_start.date_format' => '休憩開始時間を正しく入力してください',
        'breaks.*.break_start.after' => '休憩時間が不適切な値です',
        'breaks.*.break_start.before' => '休憩時間が不適切な値です',

        'breaks.*.break_end.date_format' => '休憩終了時間を正しく入力してください',
        'breaks.*.break_end.after' => '休憩時間が不適切な値です',
        'breaks.*.break_end.before' => '休憩時間もしくは退勤時間が不適切な値です',

        'note.required' => '備考を記入してください',
    ];
    }
}