<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\MeetingSession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $user  = $request->user();
        $month = $request->query('month', now()->format('Y-m'));
        MeetingSession::ensureDailyFor($month);
        $start = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $sessions = MeetingSession::withCount('attendances')
            ->whereBetween('date', [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()])
            ->when(!$user->isAdmin() && $user->department, fn ($q) => $q->where(fn ($q) => $q->where('department', $user->department)))
            ->when($request->query('type'), fn ($q, $t) => $q->where('type', $t))
            ->orderByDesc('date')->orderByDesc('id')->get();

        return view('sessions.index', compact('sessions', 'month'));
    }

    public function create(Request $request)
    {
        return view('sessions.create', ['departments' => $this->departmentsFor($request->user())]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $departments = $this->departmentsFor($user);

        $data = $request->validate([
            'type'       => ['required', Rule::in(array_keys(MeetingSession::TYPES))],
            'title'      => ['required', 'string', 'max:150'],
            'date'       => ['required', 'date'],
            'department' => ['nullable', 'string', 'max:150'],
        ]);

        // A department organiser can only create sessions for their own department
        if (!$user->isAdmin() && $user->department) {
            $data['department'] = $user->department;
        } elseif (!empty($data['department']) && !$departments->contains($data['department'])) {
            return back()->withErrors(['department' => 'Unknown department.'])->withInput();
        }
        $data['department'] = $data['department'] ?: null;

        $session = MeetingSession::create($data + ['created_by' => $user->id]);

        return redirect()->route('sessions.show', $session)->with('success', 'Session created. Mark the register below.');
    }

    /** The register: one row per expected member */
    public function show(Request $request, MeetingSession $meetingSession)
    {
        abort_unless($request->user()->canManage($meetingSession), 403);

        $members  = $meetingSession->expectedMembers();
        $existing = $meetingSession->attendances()->pluck('status', 'member_id');

        return view('sessions.register', [
            'session'  => $meetingSession,
            'members'  => $members,
            'existing' => $existing,
            'statuses' => Attendance::STATUSES,
        ]);
    }

    public function register(Request $request, MeetingSession $meetingSession)
    {
        abort_unless($request->user()->canManage($meetingSession), 403);
        abort_if($meetingSession->cancelled, 422, 'This session is cancelled.');

        $request->validate([
            'status'   => ['nullable', 'array'],
            'status.*' => [Rule::in(array_keys(Attendance::STATUSES))],
        ]);

        $input = $request->input('status', []);

        foreach ($meetingSession->expectedMembers() as $member) {
            // Anyone the organiser did not tick is recorded as absent
            Attendance::updateOrCreate(
                ['meeting_session_id' => $meetingSession->id, 'member_id' => $member->id],
                ['status' => $input[$member->id] ?? 'absent', 'marked_by' => $request->user()->id]
            );
        }

        $meetingSession->update(['registered_at' => now()]);

        return redirect()->route('sessions.show', $meetingSession)->with('success', 'Register saved.');
    }

    /** Cancel (or bring back) a session, e.g. a Tuesday with no chapel. Cancelled sessions never count. */
    public function cancel(Request $request, MeetingSession $meetingSession)
    {
        abort_unless($request->user()->canManage($meetingSession), 403);
        $meetingSession->update(['cancelled' => !$meetingSession->cancelled]);

        return back()->with('success', $meetingSession->cancelled ? 'Session cancelled. It will not count for anyone.' : 'Session restored.');
    }

    public function destroy(Request $request, MeetingSession $meetingSession)
    {
        abort_unless($request->user()->canManage($meetingSession), 403);
        $meetingSession->delete();
        return redirect()->route('sessions.index')->with('success', 'Session deleted.');
    }

    private function departmentsFor($user)
    {
        $all = Member::active()->whereNotNull('department')->where('department', '!=', '')
            ->distinct()->orderBy('department')->pluck('department');

        return (!$user->isAdmin() && $user->department) ? collect([$user->department]) : $all;
    }
}
