<?php
require_once("../config.php");

$message = "";

// Fetch all subjects
$stmt = $pdo->query("SELECT * FROM subjects ORDER BY created_at DESC");
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Subjects - Admin Dashboard</title>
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
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}
th {
    background: #f0f0f0;
}
a.btn-back {
    background: #6c757d;
    color: white;
    padding: 8px 12px;
    border-radius: 5px;
    text-decoration: none;
}
h2{
    font-weight: 700;
}
</style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>All Subjects</h2>
        <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
    </div>

    <div class="card">
        <?php if(empty($subjects)): ?>
            <p>No subjects found.</p>
        <?php else: ?>
        <table class="table table-bordered table-striped">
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