<?php
session_start();
require_once "../config.php";   // adjust path if needed

// Get user ID to update
if (!isset($_GET['id'])) {
    die("No user ID provided.");
}

$id = intval($_GET['id']);

// Fetch current user data to populate form
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $role     = $_POST['role'];

    $update = $pdo->prepare("UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id");
    
    $update->execute([
        'name' => $name,
        'email' => $email,
        'role' => $role,
        'id' => $id
    ]);

    echo "<script>alert('User updated successfully'); window.location.href='view_users.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <label>Role:</label><br>
    <select name="role" required>
        <option value="student" <?= $user['role'] == 'student' ? 'selected' : '' ?>>Student</option>
        <option value="teacher" <?= $user['role'] == 'teacher' ? 'selected' : '' ?>>Teacher</option>
        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
    </select><br><br>

    <button type="submit">Update User</button>
</form>

</body>
</html>
