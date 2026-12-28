<?php
/**
 * Contact form handler. Receives the POST from contact-us.php (via fetch),
 * validates it, checks reCAPTCHA, sends the email with PHPMailer and replies in JSON.
 */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $code, array $data): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'message' => 'Method not allowed.']);
}

$config = require __DIR__ . '/config.php';

// Honeypot: real visitors never fill this hidden field
if (!empty($_POST['website'])) {
    respond(200, ['ok' => true, 'message' => 'Thank you.']);
}

$clean = function (string $k, int $max = 0): string {
    $v = isset($_POST[$k]) ? trim((string)$_POST[$k]) : '';
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v) ?? '';
    return $max ? mb_substr($v, 0, $max) : $v;
};

$data = [
    'first_name' => $clean('first_name', 60),
    'last_name'  => $clean('last_name', 60),
    'phone'      => $clean('phone', 25),
    'email'      => $clean('email', 120),
    'subject'    => $clean('subject', 150),
    'message'    => $clean('message', 3000),
];

// ---- server-side validation (mirrors js/contact.js) ----
$errors = [];
$nameRe = "/^[\\p{L}][\\p{L}\\s.'-]{1,59}$/u";
if ($data['first_name'] === '') $errors['first_name'] = 'Please enter your first name.';
elseif (!preg_match($nameRe, $data['first_name'])) $errors['first_name'] = 'Please enter a valid first name.';
if ($data['last_name'] === '') $errors['last_name'] = 'Please enter your last name.';
elseif (!preg_match($nameRe, $data['last_name'])) $errors['last_name'] = 'Please enter a valid last name.';
if ($data['phone'] !== '') {
    $digits = preg_replace('/\D/', '', $data['phone']);
    if (!preg_match('/^\+?[0-9\s().-]{7,25}$/', $data['phone']) || strlen($digits) < 7 || strlen($digits) > 15) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
}
if ($data['email'] === '') $errors['email'] = 'Please enter your email address.';
elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
if ($data['message'] === '') $errors['message'] = 'Please tell us about your requirement.';
elseif (mb_strlen($data['message']) < 10) $errors['message'] = 'Please write at least 10 characters.';

// ---- reCAPTCHA ----
$token = isset($_POST['g-recaptcha-response']) ? (string)$_POST['g-recaptcha-response'] : '';
if ($token === '') {
    $errors['recaptcha'] = 'Please tick "I\'m not a robot".';
}
if ($errors) {
    respond(422, ['ok' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors]);
}

function verify_recaptcha(string $secret, string $token, string $ip): bool {
    $post = http_build_query(['secret' => $secret, 'response' => $token, 'remoteip' => $ip]);
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $res = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $post, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
        $res = curl_exec($ch);
        curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => $post, 'timeout' => 10]]);
        $res = @file_get_contents($url, false, $ctx);
    }
    $json = $res ? json_decode($res, true) : null;
    return is_array($json) && !empty($json['success']);
}

if (!verify_recaptcha($config['recaptcha']['secret'], $token, $_SERVER['REMOTE_ADDR'] ?? '')) {
    respond(422, ['ok' => false, 'message' => 'reCAPTCHA check failed. Please try again.', 'errors' => ['recaptcha' => 'reCAPTCHA verification failed. Please try again.']]);
}

// ---- send the email ----
require __DIR__ . '/phpmailer/Exception.php';
require __DIR__ . '/phpmailer/PHPMailer.php';
require __DIR__ . '/phpmailer/SMTP.php';

$h = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$fullName = $data['first_name'] . ' ' . $data['last_name'];
$subject = $config['subject_prefix'] . ($data['subject'] !== '' ? $data['subject'] : 'New enquiry from ' . $fullName);
$subject = str_replace(["\r", "\n"], ' ', $subject);

$mail = new PHPMailer(true);
try {
    $smtp = $config['smtp'];
    $mail->isSMTP();
    $mail->Host       = $smtp['host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtp['username'];
    $mail->Password   = $smtp['password'];
    $mail->SMTPSecure = $smtp['secure'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = (int)$smtp['port'];
    $mail->SMTPDebug  = (int)$smtp['debug'];
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($config['from_email'], $config['from_name']);
    foreach ((array)$config['to'] as $a)  { if ($a) $mail->addAddress($a); }
    foreach ((array)$config['cc'] as $a)  { if ($a) $mail->addCC($a); }
    foreach ((array)$config['bcc'] as $a) { if ($a) $mail->addBCC($a); }
    $mail->addReplyTo($data['email'], $fullName);

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = '<h3>New website enquiry</h3><table cellpadding="6" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px">'
        . '<tr><td><b>Name</b></td><td>' . $h($fullName) . '</td></tr>'
        . '<tr><td><b>Phone</b></td><td>' . $h($data['phone'] ?: '-') . '</td></tr>'
        . '<tr><td><b>Email</b></td><td>' . $h($data['email']) . '</td></tr>'
        . '<tr><td><b>Subject</b></td><td>' . $h($data['subject'] ?: '-') . '</td></tr>'
        . '<tr><td valign="top"><b>Message</b></td><td>' . nl2br($h($data['message'])) . '</td></tr></table>'
        . '<p style="color:#888;font-size:12px">Sent from the contact form at ' . $h($_SERVER['HTTP_HOST'] ?? '') . '</p>';
    $mail->AltBody = "Name: $fullName\nPhone: {$data['phone']}\nEmail: {$data['email']}\nSubject: {$data['subject']}\n\n{$data['message']}";
    $mail->send();
    respond(200, ['ok' => true, 'message' => 'Thank you! Your message has been sent. We will get back to you shortly.']);
} catch (Exception $e) {
    error_log('Contact form mail error: ' . $mail->ErrorInfo);
    respond(500, ['ok' => false, 'message' => 'Sorry, we could not send your message right now. Please call us or email info@calistotechnocast.com.']);
}
