<?php
// auth/register_teacher.php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   // if (!verify_csrf($_POST['_csrf'] ?? '')) { flash_set('error','Invalid CSRF'); header('Location: register_teacher.php'); exit; }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) //{ flash_set('error','Passwords do not match'); header('Location: register_teacher.php'); exit; }
    if (empty($name) || empty($email) || empty($password)) { flash_set('error','Fill all fields'); header('Location: register_teacher.php'); exit; }

    // check email uniqueness
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email'=>$email]);
    if ($stmt->fetch()) { flash_set('error','Email already registered'); header('Location: register_teacher.php'); exit; }

    $pwHash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO users (name,email,password,role,is_active) VALUES (:name,:email,:pw,"teacher",0)');
    $insert->execute(['name'=>$name,'email'=>$email,'pw'=>$pwHash]);

    flash_set('success','Registered. Await admin approval.');
    //header('Location: login.php'); exit;
}

$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register Teacher</title>
<link rel="stylesheet" href="style2.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="p-4"><div class="container">
  <h2>Register (Teacher)</h2>
  <?php if ($m=flash_get('error')): ?><div class="alert alert-danger"><?=htmlspecialchars($m)?></div><?php endif; ?>
  <?php if ($m=flash_get('success')): ?><div class="alert alert-success"><?=htmlspecialchars($m)?></div><?php endif; ?>
  <form method="POST">
    <a href="../index.php" class="back">Back to homepage</a>
    <input type="hidden" name="_csrf" value="<?=htmlspecialchars($token)?>">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
    <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
    <div class="mb-3"><label>Confirm Password</label><input name="confirm_password" type="password" class="form-control" required></div>
    <!-- <<button type="submit" class="btn btn-primary">Register</button> -->
     <button type="submit">Register</button>
  </form>
</div></body></html>
