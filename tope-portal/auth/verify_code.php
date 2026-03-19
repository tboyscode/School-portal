<?php
// auth/verify_code.php
require_once __DIR__ . '/../config.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

$purpose = $_GET['purpose'] ?? $_POST['purpose'] ?? 'email_update';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['_csrf'] ?? '')) { flash_set('error','Invalid CSRF'); header('Location: verify_code.php?purpose=' . urlencode($purpose)); exit; }
    $code = trim($_POST['code'] ?? '');
    if ($code === '') { flash_set('error','Enter code'); header('Location: verify_code.php?purpose=' . urlencode($purpose)); exit; }

    $stmt = $pdo->prepare('SELECT * FROM email_codes WHERE user_id=:uid AND code=:code AND purpose=:purpose AND used=0 AND expires_at > NOW() LIMIT 1');
    $stmt->execute(['uid'=>$user['id'],'code'=>$code,'purpose'=>$purpose]);
    $row = $stmt->fetch();
    if (!$row) { flash_set('error','Invalid or expired code'); header('Location: verify_code.php?purpose=' . urlencode($purpose)); exit; }

    // mark used
    $pdo->prepare('UPDATE email_codes SET used=1 WHERE id=:id')->execute(['id'=>$row['id']]);

    // apply pending change saved in session
    if ($purpose === 'email_update' && !empty($_SESSION['pending_email'])) {
        $new = $_SESSION['pending_email'];
        $pdo->prepare('UPDATE users SET email = :email, updated_at = NOW() WHERE id = :id')->execute(['email'=>$new, 'id'=>$user['id']]);
        unset($_SESSION['pending_email']);
        flash_set('success','Email updated successfully.');
    } elseif ($purpose === 'password_update' && !empty($_SESSION['pending_password'])) {
        $hash = password_hash($_SESSION['pending_password'], PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE users SET password = :pw, updated_at = NOW() WHERE id = :id')->execute(['pw'=>$hash,'id'=>$user['id']]);
        unset($_SESSION['pending_password']);
        flash_set('success','Password updated successfully.');
    } else {
        flash_set('success','Verified.');
    }
    header('Location: ../teacher/profile.php');
    exit;
}

$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Verify Code</title>
<link href="/assets/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4"><div class="container" style="max-width:600px">
  <h3>Enter verification code</h3>
  <?php if ($m=flash_get('error')): ?><div class="alert alert-danger"><?=htmlspecialchars($m)?></div><?php endif; ?>
  <?php if ($m=flash_get('success')): ?><div class="alert alert-success"><?=htmlspecialchars($m)?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="_csrf" value="<?=htmlspecialchars($token)?>">
    <input type="hidden" name="purpose" value="<?=htmlspecialchars($purpose)?>">
    <div class="mb-3"><label>Code</label><input name="code" class="form-control" required></div>
    <button class="btn btn-primary">Verify</button>
  </form>
</div></body></html>
