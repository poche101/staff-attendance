<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\MeetingSession;
use Carbon\Carbon;

class AttendanceReport
{
    /**
     * One row per active member with attended / total per scored type for the month.
     * A session only counts once its register has been saved, and only for members who were on it.
     * "Excused" sessions are left out of the total; "late" counts as present.
     *
     * @return array<int, array{member: Member, types: array<string, array{attended:int,total:int,score:?float,percent:?float}>}>
     */
    public function forMonth(string $month): array
    {
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        $rows = Attendance::query()
            ->join('meeting_sessions as s', 's.id', '=', 'attendances.meeting_session_id')
            ->whereNotNull('s.registered_at')
            ->where('s.cancelled', false)
            ->whereBetween('s.date', [$start->toDateString(), $end->toDateString()])
            ->whereIn('s.type', MeetingSession::SCORED)
            ->get(['attendances.member_id', 's.type', 'attendances.status'])
            ->groupBy('member_id');

        $out = [];
        foreach (Member::active()->orderBy('name')->get() as $member) {
            $types = [];
            foreach (MeetingSession::SCORED as $type) {
                $mine     = ($rows[$member->id] ?? collect())->where('type', $type);
                $excused  = $mine->where('status', 'excused')->count();
                $counted  = $mine->where('status', '!=', 'excused');
                $attended = $counted->whereIn('status', ['present', 'late'])->count();
                $total    = $counted->count();

                // Chapel (22 a month) and the weekly book club (4 a month) are scored against a fixed number,
                // minus any sessions the person was excused from. Only once they have at least one recorded.
                // Department / group meetings are not weekly, so they use the sessions actually held.
                $fixed = [
                    'chapel'    => (int) config('attendance.chapel_expected', 22),
                    'book_club' => (int) config('attendance.book_club_expected', 4),
                ];
                if (isset($fixed[$type]) && $mine->count() > 0) {
                    $total    = max(0, $fixed[$type] - $excused);
                    $attended = min($attended, $total);
                }

                $types[$type] = [
                    'attended' => $attended,
                    'total'    => $total,
                    'score'    => $total ? round(($attended / $total) * 10, 1) : null,
                    'percent'  => $total ? round(($attended / $total) * 100, 1) : null,
                ];
            }

            $out[] = ['member' => $member, 'types' => $types];
        }

        return $out;
    }

    /** The payload iPerform expects: only members with at least one counted session of a type. */
    public function records(string $month): array
    {
        $records = [];
        foreach ($this->forMonth($month) as $row) {
            foreach ($row['types'] as $type => $t) {
                if ($t['total'] > 0) {
                    $records[] = [
                        'iperform_user_id' => $row['member']->iperform_user_id,
                        'type'             => $type,
                        'attended'         => $t['attended'],
                        'total'            => $t['total'],
                    ];
                }
            }
        }
        return $records;
    }
}
