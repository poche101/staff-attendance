<?php

namespace App\Http\Controllers;

use App\Models\MeetingSession;
use App\Models\SyncLog;
use App\Services\AttendanceReport;
use App\Services\IPerformClient;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, AttendanceReport $report)
    {
        $month = $this->month($request);
        MeetingSession::ensureDailyFor($month);

        return view('reports.index', [
            'month'   => $month,
            'rows'    => $report->forMonth($month),
            'types'   => collect(MeetingSession::TYPES)->only(MeetingSession::SCORED),
            'pending' => MeetingSession::where('cancelled', false)->whereNull('registered_at')->whereDate('date', '<=', now())->whereBetween('date', [
                \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString(),
                \Carbon\Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString(),
            ])->count(),
            'logs'    => SyncLog::latest()->limit(8)->get(),
        ]);
    }

    /** Send this month's totals to iPerform, which updates Section 7 of each staff member's appraisal. */
    public function push(Request $request, AttendanceReport $report, IPerformClient $client)
    {
        $month   = $this->month($request);
        $records = $report->records($month);

        if (!$records) {
            return back()->with('error', 'Nothing to send: no saved registers for this month yet.');
        }

        try {
            $result  = $client->sync($month, $records);
            $message = "{$result['cycle']}: {$result['staff_received']} staff, {$result['appraisals_updated']} appraisals updated";
            SyncLog::create(['month' => $month, 'ok' => true, 'records' => count($records), 'message' => $message, 'user_id' => $request->user()->id]);
            return back()->with('success', "Sent to iPerform. {$message}.");
        } catch (\Throwable $e) {
            SyncLog::create(['month' => $month, 'ok' => false, 'records' => count($records), 'message' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return back()->with('error', $e->getMessage());
        }
    }

    private function month(Request $request): string
    {
        $m = (string) $request->input('month', now()->format('Y-m'));
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m) ? $m : now()->format('Y-m');
    }
}
