<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MeetingSession;
use App\Models\SyncLog;

class DashboardController extends Controller
{
    public function index()
    {
        $month = now()->format('Y-m');
        MeetingSession::ensureDailyFor($month);
        $sessions = MeetingSession::withCount('attendances')
            ->whereDate('date', '<=', now())
            ->orderByDesc('date')->orderByDesc('id')->limit(8)->get();

        return view('dashboard', [
            'sessions'   => $sessions,
            'members'    => Member::active()->count(),
            'thisMonth'  => MeetingSession::where('cancelled', false)->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'unmarked'   => MeetingSession::where('cancelled', false)->whereNull('registered_at')->whereDate('date', '<=', now())->count(),
            'lastSync'   => SyncLog::latest()->first(),
            'month'      => $month,
        ]);
    }
}
