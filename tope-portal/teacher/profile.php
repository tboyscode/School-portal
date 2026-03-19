<?php
// teacher/profile.php
require_once __DIR__ . '/../config.php';
require_role('teacher');
$user = current_user();

// fetch fresh info
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id'=>$user['id']]);
$me = $stmt->fetch();

$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Profile</title><link href="/assets/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4"><div class="container" style="max-width:820px">
  <h3>My Profile</h3>
  <?php if ($m=flash_get('error')): ?><div class="alert alert-danger"><?=htmlspecialchars($m)?></div><?php endif; ?>
  <?php if ($m=flash_get('success')): ?><div class="alert alert-success"><?=htmlspecialchars($m)?></div><?php endif; ?>

  <div class="card mb-3 p-3">
    <p><strong>Name:</strong> <?=htmlspecialchars($me['name'])?></p>
    <p><strong>Email:</strong> <?=htmlspecialchars($me['email'])?></p>
    <p><strong>Role:</strong> <?=htmlspecialchars($me['role'])?></p>
  </div>

  <div class="row">
    <div class="col-md-6">
      <h5>Request email change</h5>
      <form method="post" action="/auth/send_update_code.php">
        <input type="hidden" name="_csrf" value="<?=htmlspecialchars($token)?>">
        <input type="hidden" name="purpose" value="email_update">
        <div class="mb-3"><label>New email</label><input name="new_email" type="email" class="form-control" required></div>
        <button class="btn btn-warning">Send verification to current email</button>
      </form>
    </div>

    <div class="col-md-6">
      <h5>Change password</h5>
      <form method="post" action="/auth/send_update_code.php">
        <input type="hidden" name="_csrf" value="<?=htmlspecialchars($token)?>">
        <input type="hidden" name="purpose" value="password_update">
        <div class="mb-3"><label>New password</label><input name="new_password" type="password" class="form-control" required></div>
        <div class="mb-3"><label>Confirm password</label><input name="confirm_password" type="password" class="form-control" required></div>
        <button class="btn btn-warning">Send verification to current email</button>
      </form>
    </div>
  </div>

  <hr>
  <a href="/teacher/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div></body></html>
