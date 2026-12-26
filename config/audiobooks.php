<?php

return [
    'currency' => env('AUDIOBOOK_CURRENCY', 'ETB'),
    'max_active_claims' => (int) env('AUDIOBOOK_MAX_ACTIVE_CLAIMS', 1),
    'max_cover_upload_kb' => 4096,  // 4 MB
];
