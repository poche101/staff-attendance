<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // The first version made a "Tuesday chapel service" each Tuesday. Tuesday is the prayer meeting.
        DB::table('meeting_sessions')
            ->where('type', 'chapel')
            ->where('title', 'Tuesday chapel service')
            ->whereNull('department')
            ->update(['type' => 'prayer_meeting', 'title' => 'Tuesday prayer meeting']);
    }

    public function down(): void
    {
        DB::table('meeting_sessions')
            ->where('type', 'prayer_meeting')
            ->where('title', 'Tuesday prayer meeting')
            ->update(['type' => 'chapel', 'title' => 'Tuesday chapel service']);
    }
};
