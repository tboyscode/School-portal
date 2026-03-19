<?php
session_start();
require_once("../config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_username = trim($_POST['email_username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (!empty($email_username) && !empty($password) && !empty($role)) {

        // Fetch user by email/username and role
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (email = :email OR username = :username) AND role = :role LIMIT 1");
        $stmt->execute([
            ':email' => $email_username,
            ':username' => $email_username,
            ':role' => $role
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user['role'] === 'student'){
    if($_POST['class'] !== $user['class']){
        echo "<script>alert('Wrong class selected'); window.location='login.php';</script>";
        exit();
    }
}


        // Verify credentials
        if ($user && password_verify($password, $user['password'])) {
            // Set up session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['class'] = $user['class'] ?? null;

            // Role-based redirect
            switch ($user['role']) {
                case 'superadmin':
                case 'admin':
                    header("Location: ../admin/dashboard.php");
                    exit();

                case 'teacher':
                    header("Location: ../teacher/dashboard.php");
                    exit();

                case 'student':
                    $_SESSION['student_id'] = $user['id'];
                    $_SESSION['student_name'] = $user['name'];
                    $_SESSION['class'] = $user['class'] ?? '';
                    header("Location: ../student/dashboard.php");
                    exit();

                default:
                    echo "<script>alert('Invalid role!'); window.location='login.php';</script>";
                    exit();
            }
        } else {
            echo "<script>alert('Invalid credentials!'); window.location='login.php';</script>";
            exit();
        }

    } else {
        echo "<script>alert('Please fill all fields!'); window.location='login.php';</script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
