<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Tuesday's 3-hour prayer is part of the chapel, not a separate prayer meeting.
     * Earlier versions made an automatic "Tuesday prayer meeting" each Tuesday. Fold those into the Tuesday chapel,
     * keeping any register that was already marked.
     */
    public function up(): void
    {
        $prayers = DB::table('meeting_sessions')
            ->where('type', 'prayer_meeting')->where('title', 'Tuesday prayer meeting')->whereNull('department')->get();

        foreach ($prayers as $prayer) {
            $chapel = DB::table('meeting_sessions')
                ->where('type', 'chapel')->where('title', 'Daily chapel service')
                ->whereNull('department')->whereDate('date', $prayer->date)->first();

            if (!$chapel) {
                // no Tuesday chapel yet: this session simply becomes it
                DB::table('meeting_sessions')->where('id', $prayer->id)
                    ->update(['type' => 'chapel', 'title' => 'Daily chapel service']);
            } elseif ($prayer->registered_at && !$chapel->registered_at) {
                // the prayer register was marked, the chapel one was not: keep the marked one as the chapel
                DB::table('meeting_sessions')->where('id', $chapel->id)->delete();
                DB::table('meeting_sessions')->where('id', $prayer->id)
                    ->update(['type' => 'chapel', 'title' => 'Daily chapel service']);
            } else {
                DB::table('meeting_sessions')->where('id', $prayer->id)->delete();
            }
        }
    }

    public function down(): void
    {
        // not reversible: the old Tuesday prayer sessions are merged into the chapel
    }
};
