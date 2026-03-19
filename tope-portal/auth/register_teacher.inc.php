<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['_csrf'] ?? '')) { flash_set('error','Invalid CSRF'); header('Location: register_teacher.php'); exit; }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) { flash_set('error','Passwords do not match'); header('Location: register_teacher.php'); exit; }
    if (empty($name) || empty($email) || empty($password)) { flash_set('error','Fill all fields'); header('Location: register_teacher.php'); exit; }

    // check email uniqueness
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email'=>$email]);
    if ($stmt->fetch()) { flash_set('error','Email already registered'); header('Location: register_teacher.php'); exit; }

    $pwHash = password_hash($password, PASSWORD_DEFAULT);
    $check = $pdo->prepare("SELECT id FROM users WHERE email=? OR username=?");
$check->execute([$email, $username]);

if($check->rowCount() > 0){
    echo "<script>alert('User already exists!');window.location='add_user.php';</script>";
    exit();
}

    $insert = $pdo->prepare('INSERT INTO users (name,email,password,role,is_active) VALUES (:name,:email,:pw,"teacher",0)');
    $insert->execute(['name'=>$name,'email'=>$email,'pw'=>$pwHash]);

    flash_set('success','Registered. Await admin approval.');
    header('Location: login.php'); exit;
}

$token = csrf_token();