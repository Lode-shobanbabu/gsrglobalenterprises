<?php

/**
 * GSR GLOBAL ENTERPRISES - AJAX Procurement Quote Mail Handler
 *
 * Accepts POST form submissions, validates and sanitizes input, enforces
 * anti-spam and duplicate-submission protection, dispatches admin & user
 * confirmation HTML emails via PHPMailer SMTP, and returns structured JSON.
 */

declare(strict_types=1);

ob_start();
ini_set('display_errors', '0');
error_reporting(E_ALL);

define('GSR_MAIL_INTERNAL', true);

require_once __DIR__ . '/includes/phpmailer/Exception.php';
require_once __DIR__ . '/includes/phpmailer/PHPMailer.php';
require_once __DIR__ . '/includes/phpmailer/SMTP.php';
require_once __DIR__ . '/includes/email-templates.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

/**
 * Emit a clean JSON response with proper HTTP status code and exit.
 */
function sendJsonResponse(int $statusCode, array $payload): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Sanitize single-line text input and strip header-injection characters.
 */
function cleanSingleLine(mixed $raw): string
{
    $value = trim((string) $raw);
    $value = preg_replace('/[\r\n\0\x0B\x0C]+/u', ' ', $value) ?? '';
    $value = preg_replace('/\s{2,}/u', ' ', $value) ?? '';
    return trim($value);
}

/**
 * Sanitize multi-line message text while preserving intentional line breaks.
 */
function cleanMultiLine(mixed $raw): string
{
    $value = trim((string) $raw);
    $value = str_replace(["\r\n", "\r", "\0"], ["\n", "\n", ''], $value);
    return trim($value);
}

/**
 * Compute string length safely whether mbstring is loaded or not.
 */
function textLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Resolve client IP address cleanly for metadata & duplicate throttling.
 */
function getClientIp(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/**
 * Check duplicate submission & rate limits via temp-file storage (no DB needed).
 *
 * @return array{blocked: bool, message: string, file: string, state: array}
 */
function checkRateLimit(string $ip, string $submissionHash, int $cooldownSeconds): array
{
    $tempDir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR);
    $file    = $tempDir . DIRECTORY_SEPARATOR . 'gsr_mail_rl_' . md5($ip) . '.json';
    $now     = time();
    $state   = [
        'recent'     => [],
        'last_hash'  => '',
        'last_time'  => 0,
    ];

    if (is_file($file) && is_readable($file)) {
        $decoded = json_decode((string) file_get_contents($file), true);
        if (is_array($decoded)) {
            $state = array_merge($state, $decoded);
        }
    }

    // Keep timestamps within last 10 minutes
    $state['recent'] = array_values(array_filter(
        (array) ($state['recent'] ?? []),
        static fn($ts): bool => is_int($ts) && ($now - $ts) < 600
    ));

    // Block identical enquiry re-sent within cooldown window
    if (
        $state['last_hash'] === $submissionHash &&
        ($now - (int) $state['last_time']) < $cooldownSeconds
    ) {
        return [
            'blocked' => true,
            'message' => 'Your enquiry was already received. Please wait a minute before submitting again.',
            'file'    => $file,
            'state'   => $state,
        ];
    }

    // Cap burst spam to max 5 enquiries per 10 minutes from same IP
    if (count($state['recent']) >= 5) {
        return [
            'blocked' => true,
            'message' => 'Too many enquiries submitted in a short period. Please wait a few minutes and try again.',
            'file'    => $file,
            'state'   => $state,
        ];
    }

    return [
        'blocked' => false,
        'message' => '',
        'file'    => $file,
        'state'   => $state,
    ];
}

/**
 * Persist updated rate-limit record after successful admin email dispatch.
 */
function saveRateLimitState(string $file, array $state, string $submissionHash): void
{
    $now = time();
    $state['recent'][]  = $now;
    $state['last_hash'] = $submissionHash;
    $state['last_time'] = $now;
    @file_put_contents($file, json_encode($state), LOCK_EX);
}

/**
 * Create and configure a PHPMailer instance for SMTP delivery.
 */
function createMailer(array $config): PHPMailer
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = (string) ($config['smtp_host'] ?? '');
    $mail->Port       = (int) ($config['smtp_port'] ?? 587);
    $mail->SMTPAuth   = (bool) ($config['smtp_auth'] ?? true);
    $mail->Username   = (string) ($config['smtp_username'] ?? '');
    $mail->Password   = (string) ($config['smtp_password'] ?? '');
    $mail->Timeout    = (int) ($config['smtp_timeout'] ?? 15);
    $mail->CharSet    = 'UTF-8';
    $mail->Encoding   = 'base64';
    $mail->SMTPDebug  = 0;

    $encryption = strtolower((string) ($config['smtp_encryption'] ?? 'tls'));
    if ($encryption === 'ssl' || $encryption === 'smtps') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } elseif ($encryption === 'tls' || $encryption === 'starttls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }

    $mail->setFrom(
        (string) ($config['from_email'] ?? $config['smtp_username']),
        (string) ($config['from_name'] ?? 'GSR Global Enterprises')
    );

    return $mail;
}

// 1. Enforce POST Method
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    sendJsonResponse(405, [
        'success' => false,
        'message' => 'Method not allowed. Please submit the form using POST.',
    ]);
}

// 2. Load SMTP Configuration
$configPath = __DIR__ . '/config/mail-config.php';
if (!is_file($configPath)) {
    error_log('[GSR Mail] Missing config/mail-config.php');
    sendJsonResponse(500, [
        'success' => false,
        'message' => 'Mail service configuration is unavailable. Please contact us directly at gsrglobalenterprises@gmail.com.',
    ]);
}
$config = require $configPath;

if (
    empty($config['smtp_host']) ||
    empty($config['smtp_username']) ||
    empty($config['smtp_password']) ||
    $config['smtp_password'] === 'YOUR_APP_PASSWORD_HERE'
) {
    error_log('[GSR Mail] SMTP credentials are not configured yet in config/mail-config.php');
    sendJsonResponse(500, [
        'success' => false,
        'message' => 'Mail server SMTP credentials are not yet configured. Please reach us directly at gsrglobalenterprises@gmail.com or +91 79896 35764.',
    ]);
}

// 3. Spam Check A: Hidden Honeypot Field
$honeypot = trim((string) ($_POST['gsr_hp_check'] ?? ''));
if ($honeypot !== '') {
    // Pretend success to bots while dropping the spam payload silently
    sendJsonResponse(200, [
        'success' => true,
        'message' => 'Thank you! Your procurement enquiry has been received.',
    ]);
}

// 4. Spam Check B: Minimum Form Fill Delay (clock-skew safe client elapsed duration)
$elapsedMs  = isset($_POST['form_elapsed_ms']) ? (float) $_POST['form_elapsed_ms'] : null;
$minSeconds = (float) ($config['min_submit_seconds'] ?? 1.5);
if ($elapsedMs !== null && $elapsedMs >= 0 && ($elapsedMs / 1000) < $minSeconds) {
    sendJsonResponse(429, [
        'success' => false,
        'message' => 'Please take a moment to review your enquiry details before submitting.',
    ]);
}

// 5. Extract & Sanitize All Existing Form Fields
$data = [
    'fullName' => cleanSingleLine($_POST['fullName'] ?? ''),
    'company'  => cleanSingleLine($_POST['company'] ?? ''),
    'email'    => cleanSingleLine($_POST['email'] ?? ''),
    'phone'    => cleanSingleLine($_POST['phone'] ?? ''),
    'industry' => cleanSingleLine($_POST['industry'] ?? ''),
    // 'product'  => cleanSingleLine($_POST['product'] ?? ''),
    // 'quantity' => cleanSingleLine($_POST['quantity'] ?? ''),
    'message'  => cleanMultiLine($_POST['message'] ?? ''),
];

// 6. Strict Server-Side Validation
$errors = [];

if (
    textLength($data['fullName']) < 2 ||
    textLength($data['fullName']) > 120 ||
    !preg_match('/^[\p{L}\p{M}\s.\'’-]+$/u', $data['fullName'])
) {
    $errors['fullName'] = 'Please enter a valid full name (letters only, 2 to 120 characters).';
}

if (textLength($data['company']) < 2 || textLength($data['company']) > 150) {
    $errors['company'] = 'Please enter your company or organization name.';
}

if (
    $data['email'] === '' ||
    textLength($data['email']) > 160 ||
    !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
) {
    $errors['email'] = 'Please enter a valid business email address.';
}

$phoneDigits = preg_replace('/\D+/', '', $data['phone']) ?? '';
$hasPlus     = str_starts_with($data['phone'], '+');
$phoneOk     = preg_match('/^[+\d\s().-]{7,25}$/', $data['phone'])
    && ($hasPlus
        ? (strlen($phoneDigits) >= 8 && strlen($phoneDigits) <= 13)
        : strlen($phoneDigits) === 10);

if (!$phoneOk) {
    $errors['phone'] = 'Please enter a valid contact phone number.';
}

if ($data['industry'] === '' || textLength($data['industry']) > 120) {
    $errors['industry'] = 'Please select your industry sector.';
}

// if (textLength($data['product']) < 2 || textLength($data['product']) > 200) {
//     $errors['product'] = 'Please specify the product or service required.';
// }

// if (textLength($data['quantity']) > 200) {
//     $errors['quantity'] = 'Quantity / project requirements must not exceed 200 characters.';
// }

if (textLength($data['message']) < 5 || textLength($data['message']) > 3000) {
    $errors['message'] = 'Please enter your enquiry message (at least 5 characters).';
}

if (!empty($errors)) {
    sendJsonResponse(400, [
        'success' => false,
        'message' => reset($errors),
        'errors'  => $errors,
    ]);
}

// 7. Duplicate & Rate-Limit Protection
$clientIp       = getClientIp();
// $submissionHash = hash('sha256', strtolower($data['email']) . '|' . strtolower($data['product']) . '|' . $data['message']);
$submissionHash = hash('sha256', strtolower($data['email']) . '|' . $data['message']);
$cooldown       = (int) ($config['rate_limit_seconds'] ?? 60);
$rateLimit      = checkRateLimit($clientIp, $submissionHash, $cooldown);

if ($rateLimit['blocked']) {
    sendJsonResponse(429, [
        'success' => false,
        'message' => $rateLimit['message'],
    ]);
}

// Prepare metadata
$tz = new DateTimeZone('Asia/Kolkata');
$nowDt = new DateTimeImmutable('now', $tz);
$meta = [
    'referenceId' => 'GSR-' . $nowDt->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
    'submittedAt' => $nowDt->format('d M Y, h:i A') . ' IST',
    'ipAddress'   => $clientIp,
];

// 8. Dispatch Admin Email via PHPMailer SMTP
$adminTemplate = buildAdminEnquiryEmail($data, $meta);

try {
    $mail = createMailer($config);
    $mail->addAddress(
        (string) ($config['admin_email'] ?? 'gsrglobalenterprises@gmail.com'),
        (string) ($config['admin_name'] ?? 'GSR Global Enterprises')
    );
    $mail->addReplyTo($data['email'], $data['fullName']);
    $mail->isHTML(true);
    $mail->Subject = $adminTemplate['subject'];
    $mail->Body    = $adminTemplate['html'];
    $mail->AltBody = $adminTemplate['text'];
    $mail->send();
} catch (MailException | \Throwable $e) {
    error_log('[GSR Mail] Admin email failed: ' . $e->getMessage());
    sendJsonResponse(500, [
        'success' => false,
        'message' => 'We could not send your enquiry at the moment due to a mail server issue. Please try again or email us directly at gsrglobalenterprises@gmail.com.',
    ]);
}

// Record successful submission to block accidental double submits
saveRateLimitState($rateLimit['file'], $rateLimit['state'], $submissionHash);

// 9. Dispatch User Confirmation Email (graceful fallback if auto-reply fails)
$confirmationSent = false;
$userTemplate     = buildUserConfirmationEmail($data, $meta);

try {
    $confirmMail = createMailer($config);
    $confirmMail->addAddress($data['email'], $data['fullName']);
    $confirmMail->addReplyTo(
        (string) ($config['admin_email'] ?? 'gsrglobalenterprises@gmail.com'),
        (string) ($config['from_name'] ?? 'GSR Global Enterprises')
    );
    $confirmMail->isHTML(true);
    $confirmMail->Subject = $userTemplate['subject'];
    $confirmMail->Body    = $userTemplate['html'];
    $confirmMail->AltBody = $userTemplate['text'];
    $confirmMail->send();
    $confirmationSent = true;
} catch (MailException | \Throwable $e) {
    error_log('[GSR Mail] Confirmation email failed for ' . $data['email'] . ': ' . $e->getMessage());
}

// 10. Return Final JSON Success Response
sendJsonResponse(200, [
    'success'          => true,
    'message'          => $confirmationSent
        ? 'Thank you! Your procurement enquiry has been submitted and a confirmation email has been sent to ' . $data['email'] . '. Our team will contact you shortly.'
        : 'Thank you! Your procurement enquiry has been received. Our team will contact you shortly.',
    'referenceId'      => $meta['referenceId'],
    'confirmationSent' => $confirmationSent,
]);
