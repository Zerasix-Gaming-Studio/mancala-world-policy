<?php
declare(strict_types=1);

return [
    'app_name' => 'Mancala World',
    'company' => 'Zerasix Gaming Studio LLP',
    'website' => 'https://zerasix.in',
    'support_email' => 'support@zerasix.in',
    'db_path' => getenv('SQLITE_DB_PATH') ?: (__DIR__ . '/data/data_requests.db'),
    'otp_secret' => getenv('OTP_SECRET') ?: 'change-this-to-a-long-random-secret',
    'otp_ttl_seconds' => 600, // 10 minutes
    'smtp_from' => getenv('SMTP_FROM') ?: 'support@zerasix.in',
    'dev_log_otp' => getenv('DEV_LOG_OTP') === '1',
];
