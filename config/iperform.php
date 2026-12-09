<?php

return [
    // Base URL of the iPerform site, no trailing slash, e.g. https://iperform.christembassylz5.org
    'url'   => rtrim((string) env('IPERFORM_URL', ''), '/'),

    // Same value as ATTENDANCE_API_TOKEN in the iPerform .env
    'token' => env('IPERFORM_TOKEN'),
];
