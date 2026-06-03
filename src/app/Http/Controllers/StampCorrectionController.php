<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StampCorrectionRequest;

class StampCorrectionController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // 承認待ち
        $pendingRequests = StampCorrectionRequest::with('attendance')
        ->where('user_id', $user->id)
        ->where('status', 'pending')
        ->get();

        // 承認済み
        $approvedRequests = StampCorrectionRequest::with('attendance')
        ->where('user_id', $user->id)
        ->where('status', 'approved')
        ->get();

        return view('stamp_correction.index', compact('pendingRequests', 'approvedRequests'));
    }
}
