<?php
// auth/send_update_code.php
require_once __DIR__ . '/../config.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php'); exit;
}
if (!verify_csrf($_POST['_csrf'] ?? '')) {
    flash_set('error','Invalid CSRF.'); header('Location: ../teacher/profile.php'); exit;
}

$purpose = $_POST['purpose'] ?? '';
if (!in_array($purpose, ['email_update','password_update'])) {
    flash_set('error','Invalid request'); header('Location: ../teacher/profile.php'); exit;
}

// For email update: new_email provided. For password update: new_password provided.
if ($purpose === 'email_update') {
    $new_email = trim($_POST['new_email'] ?? '');
    if (empty($new_email) || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        flash_set('error','Enter a valid email'); header('Location: ../teacher/profile.php'); exit;
    }
    // Save pending new email in session
    $_SESSION['pending_email'] = $new_email;
} else {
    $new_password = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($new_password === '' || $new_password !== $confirm) {
        flash_set('error','Passwords do not match or empty'); header('Location: ../teacher/profile.php'); exit;
    }
    $_SESSION['pending_password'] = $new_password;
}

// generate code and store in email_codes
$code = (string)random_int(100000, 999999);
$expires = (new DateTime('+15 minutes'))->format('Y-m-d H:i:s');

$ins = $pdo->prepare('INSERT INTO email_codes (user_id, code, purpose, expires_at) VALUES (:uid, :code, :purpose, :exp)');
$ins->execute(['uid'=>$user['id'], 'code'=>$code, 'purpose'=>$purpose, 'exp'=>$expires]);

// send code to current email
$current = $pdo->prepare('SELECT email FROM users WHERE id = :id LIMIT 1');
$current->execute(['id'=>$user['id']]);
$row = $current->fetch();
$to = $row['email'] ?? null;

if ($to) {
    $subject = 'TOPE Portal verification code';
    $body = "Your verification code for {$purpose} is: <strong>{$code}</strong>. It expires in 15 minutes.";
    $sent = send_email($to, $subject, $body);
    if ($sent) flash_set('success','Verification code sent to your current email.');
    else flash_set('success','Code saved. (Mailer failed or not configured; pull code from DB for now).');
} else {
    flash_set('error','No current email found.'); 
}
header('Location: ../auth/verify_code.php?purpose=' . urlencode($purpose));
exit;
