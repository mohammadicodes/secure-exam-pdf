<?php

return [
    'disk' => env('EXAM_DISK', 'local'),
    'page_dpi' => (int) env('EXAM_PAGE_DPI', 160),
    'allow_print' => (bool) env('EXAM_PDF_ALLOW_PRINT', false),
    'retain_source' => (bool) env('EXAM_SOURCE_RETENTION', false),
    'download_ttl' => (int) env('EXAM_DOWNLOAD_TTL', 15),
    'retention_hours' => (int) env('EXAM_RETENTION_HOURS', 24),
    'chrome_path' => env('CHROME_PATH'),
    'node_path' => env('NODE_PATH'),
    'npm_path' => env('NPM_PATH'),
    'max_pages' => (int) env('EXAM_MAX_PAGES', 100),
    'max_questions_per_page' => (int) env('EXAM_MAX_QUESTIONS_PER_PAGE', 20),
];
