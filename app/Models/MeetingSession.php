<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingSession extends Model
{
    protected $table = 'meeting_sessions';

    /** Types that count towards iPerform Section 7. "other" is recorded but never sent. */
    public const TYPES = [
        'chapel'         => 'Chapel service',
        'book_club'      => 'Blue Elite Book Club',
        'staff_meeting'  => 'Dept./Group staff meeting',
        'prayer_meeting' => 'Dept./Group prayer meeting',
        'other'          => 'Other (not scored)',
    ];

    public const SCORED = ['chapel', 'book_club', 'staff_meeting', 'prayer_meeting'];

    protected $fillable = ['type', 'title', 'date', 'department', 'created_by', 'registered_at', 'cancelled'];

    protected $casts = ['date' => 'date', 'registered_at' => 'datetime', 'cancelled' => 'boolean'];

    /**
     * Created automatically for every month:
     *  - Daily chapel, Monday to Friday (about 22 a month) -> iPerform Section 7 row 2. Tuesday's chapel is the 3-hour prayer.
     *  - Blue Elite Book Club every Tuesday                -> Section 7 row 5.
     * Department / group meetings are not weekly, so organisers add those by hand (they also feed row 5).
     * Safe to call any number of times. A day with no meeting is cancelled, not deleted, so it is not made again.
     */
    public static function ensureDailyFor(string $month): void
    {
        $day = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $day->copy()->endOfMonth();

        for (; $day->lte($end); $day->addDay()) {
            if ($day->isWeekend()) {
                continue;
            }

            static::firstOrCreate(
                ['date' => $day->toDateString(), 'department' => null, 'title' => 'Daily chapel service'],
                ['type' => 'chapel']
            );

            if ($day->isTuesday()) {
                static::firstOrCreate(
                    ['date' => $day->toDateString(), 'department' => null, 'title' => 'Tuesday Blue Elite Book Club'],
                    ['type' => 'book_club']
                );
            }
        }
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /** Who is expected: everyone for a general session, one department's staff otherwise. */
    public function expectedMembers()
    {
        return Member::active()
            ->when($this->department, fn ($q) => $q->where('department', $this->department))
            ->orderBy('name')->get();
    }
}
