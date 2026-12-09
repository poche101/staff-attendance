<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['meeting_session_id', 'member_id', 'status', 'marked_by'];

    public const STATUSES = ['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent', 'excused' => 'Excused'];

    public function session()
    {
        return $this->belongsTo(MeetingSession::class, 'meeting_session_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
