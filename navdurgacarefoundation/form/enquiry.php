<?php
/**
 * Enquiry form handler (replaces the missing form/process-*.php files from the old theme).
 * - POST only, validates input, honeypot + minimum fill time + simple per-IP rate limit.
 * - Sends a plain-text email to the foundation. Needs a working mail() / sendmail on the host
 *   (check on the live server: see audit "needs live server").
 * - JSON response for the JavaScript form, redirect back to the page for no-JS visitors.
 */
require_once __DIR__ . '/../inc/config.php';

$wantsJson = isset($_POST['ajax']) || (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'));

function respond(bool $ok, string $msg, bool $json, int $code = 200): void {
    if ($json) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode(['ok' => $ok, 'error' => $ok ? null : $msg]);
        exit;
    }
    $dest = '/contact-us?' . ($ok ? 'sent=1' : 'error=1') . '#enquiry';
    header('Location: ' . $dest, true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    header('Location: /contact-us#enquiry', true, 303);
    exit;
}

// Same-origin check (best effort).
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && !preg_match('#^https://(www\.)?navdurgacarefoundation\.com$#i', $origin) && !preg_match('#^http://(localhost|127\.0\.0\.1)(:\d+)?$#', $origin)) {
    respond(false, 'bad origin', $wantsJson, 403);
}

// Bots: honeypot filled, or form submitted faster than a person could.
if (!empty($_POST['website'])) { respond(true, '', $wantsJson); }
$ts = (int)($_POST['ts'] ?? 0);
if ($ts > 0 && (time() - $ts) < 3) { respond(true, '', $wantsJson); }

$clean = function (string $key, int $max): string {
    $v = isset($_POST[$key]) ? (string)$_POST[$key] : '';
    $v = trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $v));
    return mb_substr($v, 0, $max);
};
$name = $clean('name', 80);
$phone = $clean('phone', 18);
$city = $clean('city', 80);
$for = $clean('for', 30);
$message = trim(mb_substr((string)($_POST['message'] ?? ''), 0, 800));
$ctx = $clean('ctx', 120);

$digits = preg_replace('/\D/', '', $phone);
if (mb_strlen($name) < 2 || strlen($digits) < 8 || strlen($digits) > 15) {
    respond(false, 'Please check your name and phone number.', $wantsJson, 422);
}

// Rate limit: 5 enquiries per hour per IP (hashed; nothing personal is stored).
$ip = $_SERVER['REMOTE_ADDR'] ?? '0';
$bucket = sys_get_temp_dir() . '/ndcf_rl_' . hash('sha256', $ip . date('YmdH'));
$count = is_file($bucket) ? (int)file_get_contents($bucket) : 0;
if ($count >= 5) { respond(false, 'Too many requests. Please call us instead.', $wantsJson, 429); }
@file_put_contents($bucket, (string)($count + 1), LOCK_EX);

$subject = 'Website enquiry' . ($ctx !== '' ? ' - ' . $ctx : '') . ' - ' . $name;
$body = "New enquiry from navdurgacarefoundation.com\n\n"
      . "Name: $name\nPhone: $phone\nCity/town: " . ($city ?: '-') . "\nEnquiry is for: " . ($for ?: '-') . "\n"
      . "Page: " . ($ctx ?: '-') . "\n\nMessage:\n" . ($message ?: '-') . "\n";
$headers = [
    'From' => 'Website enquiries <noreply@navdurgacarefoundation.com>',
    'Content-Type' => 'text/plain; charset=utf-8',
    'X-Mailer' => 'NDCF-enquiry-form',
];
$sent = @mail(EMAIL, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
if (!$sent) {
    error_log('NDCF enquiry: mail() failed');
    respond(false, 'Could not send.', $wantsJson, 500);
}
respond(true, '', $wantsJson);
