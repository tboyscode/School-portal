<?php
require_once("../config.php");

// Assuming you're using mysqli not PDO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'teacher';

    // 🔍 Check if email OR username already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1");
    $check->execute([':email'=>$email, ':username'=>$username]);

    if ($check->rowCount() > 0) {
        echo "<script>alert('Email or Username already exists! Try another one'); window.location='dashboard.php';</script>";
        exit();
    }

    // Insert teacher
    $stmt = $pdo->prepare("INSERT INTO users (name, email, username, password, role, status) 
                           VALUES (:name, :email, :username, :password, :role, 'pending')");
    $stmt->execute([
        ':name'=>$name,
        ':email'=>$email,
        ':username'=>$username,
        ':password'=>$password,
        ':role'=>$role,
    ]);

    echo "<script>alert('Teacher registered successfully but awaiting admin approval'); window.location='dashboard.php';</script>";
}
?>
