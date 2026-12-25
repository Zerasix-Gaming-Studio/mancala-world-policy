<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function json_response(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function hash_otp(string $email, string $code, string $secret): string
{
    return hash('sha256', $email . ':' . $code . ':' . $secret);
}

function send_otp_email(string $toEmail, string $code, array $config): bool
{
    $fromAddr = $config['smtp_from'];
    $subject = 'Your Mancala World 6-Digit Verification Code';
    $body = "Your 6-digit verification code is: {$code}\n"
          . "It expires in 10 minutes.\n\n"
          . "— {$config['company']} ({$config['support_email']})";

    $headers = [
        'From: ' . $fromAddr,
        'Reply-To: ' . $fromAddr,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    if ($config['dev_log_otp']) {
        error_log("[DEV OTP] {$toEmail} -> {$code}");
        return true;
    }

    return mail($toEmail, $subject, $body, implode("\r\n", $headers));
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_response(405, ['error' => 'Method not allowed.']);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '{}', true);
if (!is_array($data)) {
    json_response(400, ['error' => 'Invalid JSON payload.']);
}

$action = (string)($_GET['action'] ?? '');
$pdo = get_db($config);

if ($action === 'request-code') {
    $username = trim((string)($data['username'] ?? ''));
    $email = strtolower(trim((string)($data['email'] ?? '')));
    $reqDate = trim((string)($data['date'] ?? ''));

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $reqDate === '') {
        json_response(400, ['error' => 'Username, valid email, and date are required.']);
    }

    $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expiresAt = time() + (int)$config['otp_ttl_seconds'];
    $codeHash = hash_otp($email, $code, $config['otp_secret']);

    $stmt = $pdo->prepare(<<<'SQL'
        INSERT INTO otp_challenges (email, username, request_date, code_hash, expires_at)
        VALUES (:email, :username, :request_date, :code_hash, :expires_at)
        ON CONFLICT(email) DO UPDATE SET
            username = excluded.username,
            request_date = excluded.request_date,
            code_hash = excluded.code_hash,
            expires_at = excluded.expires_at
    SQL);
    $stmt->execute([
        ':email' => $email,
        ':username' => $username,
        ':request_date' => $reqDate,
        ':code_hash' => $codeHash,
        ':expires_at' => $expiresAt,
    ]);

    if (!send_otp_email($email, $code, $config)) {
        json_response(500, ['error' => 'Failed to send verification email.']);
    }

    json_response(200, ['ok' => true]);
}

if ($action === 'verify-code') {
    $email = strtolower(trim((string)($data['email'] ?? '')));
    $code = trim((string)($data['code'] ?? ''));

    if ($email === '' || !preg_match('/^\d{6}$/', $code)) {
        json_response(400, ['error' => 'Enter a valid 6-digit code.']);
    }

    $stmt = $pdo->prepare(
        'SELECT email, username, request_date, code_hash, expires_at FROM otp_challenges WHERE email = :email'
    );
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch();

    if (!$row) {
        json_response(400, ['error' => 'No pending code found for this email.']);
    }

    $now = time();
    if ($now > (int)$row['expires_at']) {
        $del = $pdo->prepare('DELETE FROM otp_challenges WHERE email = :email');
        $del->execute([':email' => $email]);
        json_response(400, ['error' => 'Verification code expired. Request a new one.']);
    }

    $expectedHash = hash_otp($email, $code, $config['otp_secret']);
    if (!hash_equals((string)$row['code_hash'], $expectedHash)) {
        json_response(400, ['error' => 'Invalid verification code.']);
    }

    $pdo->beginTransaction();
    try {
        $deleteExisting = $pdo->prepare('DELETE FROM user_requests WHERE email = :email');
        $deleteExisting->execute([':email' => $email]);

        $insert = $pdo->prepare(<<<'SQL'
            INSERT INTO user_requests (username, email, request_date, verified_at)
            VALUES (:username, :email, :request_date, :verified_at)
        SQL);
        $insert->execute([
            ':username' => $row['username'],
            ':email' => $row['email'],
            ':request_date' => $row['request_date'],
            ':verified_at' => $now,
        ]);

        $clearOtp = $pdo->prepare('DELETE FROM otp_challenges WHERE email = :email');
        $clearOtp->execute([':email' => $email]);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        json_response(500, ['error' => 'Database save failed.']);
    }

    json_response(200, ['ok' => true, 'saved' => true]);
}

json_response(404, ['error' => 'Endpoint not found.']);
