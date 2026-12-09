<?php

return [
    // Each staff member is expected to attend this many chapels in a month (weekdays).
    // Chapel score = attended / this number (excused chapels are taken off it), then x 10 for the Section 7 row.
    'chapel_expected' => (int) env('CHAPEL_EXPECTED', 22),

    // Blue Elite Book Club is every Tuesday: each staff member is expected at this many a month.
    // Scored against this fixed number, not against how many sessions happen to have been marked.
    'book_club_expected' => (int) env('BOOK_CLUB_EXPECTED', 4),
];
