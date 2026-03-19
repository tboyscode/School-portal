<?php
// functions.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(16));
        return $_SESSION['_csrf'];
    }
}

function verify_csrf($token): bool {
    return isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], (string)$token);
}

function flash_set(string $k, string $v) { $_SESSION['flash'][$k] = $v; }
function flash_get(string $k) { $v = $_SESSION['flash'][$k] ?? null; unset($_SESSION['flash'][$k]); return $v; }

function is_logged_in(): bool { return !empty($_SESSION['user']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }

function require_role(string $role) {
    if (!is_logged_in() || ($_SESSION['user']['role'] ?? '') !== $role) {
        header('Location: /auth/login.php'); exit;
    }
}

// Simple send_email wrapper (configure SMTP below)
function send_email(string $to, string $subject, string $body): bool {
    if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
        // Composer not installed — fallback to mail() (may not work on localhost)
        return mail($to, $subject, $body, "From: " . SITE_FROM_NAME . " <" . SITE_FROM_EMAIL . ">\r\nContent-type: text/html");
    }
    require_once __DIR__ . '/vendor/autoload.php';
    $mail = new PHPMailer(true);
    try {
        // SMTP config - CHANGE to your SMTP provider
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'smtp_user';
        $mail->Password = 'smtp_pass';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom(SITE_FROM_EMAIL, SITE_FROM_NAME);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mailer error: ' . $e->getMessage());
        return false;
    }
}
