<?php
session_start();
require_once "../config.php";

// Ensure ID exists
if (!isset($_GET['id'])) {
    die("No user ID provided.");
}

$id = intval($_GET['id']);

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();

if (!$user) die("User not found.");

// Handle update request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = trim($_POST['name']);
    $new_username = trim($_POST['new_username']);
    $role         = trim($_POST['role']);

    // Update user data (email NOT modified here)
    $update = $pdo->prepare("UPDATE users SET name = :name, username = :username, role = :role WHERE id = :id");
    $update->execute([
        'name'     => $name,
        'username' => $new_username,
        'role'     => $role,
        'id'       => $id
    ]);

    echo "<script>alert('User updated successfully'); window.location.href='dashboard.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; padding:30px; }
        form { background:#fff; padding:20px; width:350px; box-shadow:0 0 10px rgba(0,0,0,.1); border-radius:8px; }
        input,select,button { width:100%; padding:10px; margin-top:10px; border-radius:5px; }
        input[disabled] { background:#eaeaea; cursor:not-allowed; }
        button { background:#007BFF; color:#fff; border:none; font-weight:bold; }
        button:hover { background:#0056b3; }
        h2 { margin-bottom:15px; }
    </style>
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    <label>Email (Not Editable Here)</label>
    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>

    <label>Current Username</label>
    <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>

    <label>New Username</label>
    <input type="text" name="new_username" value="<?= htmlspecialchars($user['username']) ?>" required>

    <label>Full Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

    <label>Role</label>
    <select name="role" required>
        <option value="student" <?= $user['role']=="student"?'selected':'' ?>>Student</option>
        <option value="teacher" <?= $user['role']=="teacher"?'selected':'' ?>>Teacher</option>
        <option value="admin"   <?= $user['role']=="admin"?'selected':'' ?>>Admin</option>
    </select>

    <button type="submit">Save Changes</button>
</form>

</body>
</html>
