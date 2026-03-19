<?php
session_start();
require_once("../config.php");

// Ensure admin is logged in
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'superadmin')) {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// Handle subject creation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject_name = trim($_POST['subject_name']);
    $class_scope = $_POST['class_scope'];

    if (!empty($subject_name) && !empty($class_scope)) {
        $check = $pdo->prepare("SELECT * FROM subjects WHERE LOWER(subject_name) = LOWER(:subject_name)");
        $check->execute([':subject_name' => $subject_name]);
        $existing = $check->fetch();

        if ($existing) {
            $message = "<div class='alert alert-danger'>⚠️ Subject already exists!</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, class_scope, created_at) VALUES (:subject_name, :class_scope, NOW())");
            $stmt->execute([
                ':subject_name' => $subject_name,
                ':class_scope' => $class_scope
            ]);
            $message = "<div class='alert alert-success'>✅ Subject created successfully!</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>⚠️ Please fill in all fields.</div>";
    }
}

// Fetch all subjects
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Subject - Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body {
    font-family: Arial, sans-serif;
    background:linear-gradient(135deg,#1f242d,#323946);
    color: white;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 900px;
    margin: auto;
}
.card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
button, .btn {
    border: none;
    border-radius: 5px;
    padding: 8px 12px;
    cursor: pointer;
    text-decoration: none;
}
.btn-primary {
    background: #007BFF;
    color: white;
}
.btn-secondary {
    background: #6c757d;
    color: white;
}
table th {
    background: #f0f0f0;
}
</style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Admin Dashboard - Create Subject</h2>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?= $message ?>

    <div class="card">
        <h4>Create New Subject</h4>
        <form method="POST">
            <div class="mb-3">
                <label for="subject_name" class="form-label">Subject Name</label>
                <input type="text" name="subject_name" id="subject_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="class_scope" class="form-label">Applicable Classes</label>
                <select name="class_scope" id="class_scope" class="form-select" required>
                    <option value="">Select Class Scope</option>
                    <option value="All">All Classes (JSS1–SS3)</option>
                    <option value="JSS">JSS1–JSS3</option>
                    <option value="SS">SS1–SS3</option>
                    <option value="JSS1">JSS1</option>
                    <option value="JSS2">JSS2</option>
                    <option value="JSS3">JSS3</option>
                    <option value="SS1">SS1</option>
                    <option value="SS2">SS2</option>
                    <option value="SS3">SS3</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create Subject</button>
        </form>
    </div>

    <div class="card">
        <h4>All Subjects</h4>
        <?php if(empty($subjects)): ?>
            <p>No subjects found.</p>
        <?php else: ?>
        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject Name</th>
                    <th>Class Scope</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($subjects as $index => $subject): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($subject['subject_name']) ?></td>
                        <td><?= htmlspecialchars($subject['class_scope']) ?></td>
                        <td><?= htmlspecialchars($subject['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>