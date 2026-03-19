<?php
require_once '../config.php'; // Ensure this connects $pdo properly

// Fetch pending teachers
$pending = $pdo->query("SELECT * FROM users WHERE role='teacher' AND is_active=0")->fetchAll(PDO::FETCH_ASSOC);
$teachers = $pdo->query("SELECT * FROM users WHERE role='teacher'")->fetchAll(PDO::FETCH_ASSOC);
$students = $pdo->query("SELECT * FROM users WHERE role='student'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { background: #1f242d; color: #fff; }
.card, .table { background: #323946; color: #fff; }
.table th, .table td { color: #000; }
a.btn { color: #fff; }
</style>
</head>
<body class="p-4">
<div class="container">

<h2>Admin Dashboard</h2>
<a href="../auth/logout.php" class="btn btn-secondary mb-3">Logout</a>

<!-- Pending Teachers -->
<div class="card p-3 mb-4">
<h4>Pending Teachers</h4>
<?php if (empty($pending)): ?>
<p>No pending teachers.</p>
<?php else: ?>
<table class="table table-bordered">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach($pending as $p): ?>
<tr>
<td><?= htmlspecialchars($p['name']) ?></td>
<td><?= htmlspecialchars($p['email']) ?></td>
<td>
<a href="approve.php?id=<?= $p['id'] ?>" class="btn btn-success btn-sm">Approve</a>
<a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>

<!-- Counts -->
<div class="card p-3 mb-4">
<h4>Teachers (Total: <?= count($teachers) ?>)</h4>
<h4>Students (Total: <?= count($students) ?>)</h4>
</div>

<!-- Create User Form -->
<div class="card p-3 mb-4" style="max-width:500px;">
<h4>Create New User</h4>
<form action="teacher_create.php" method="post">
<div class="mb-3">
<label for="name" class="form-label">Name</label>
<input type="text" name="name" id="name" class="form-control" required>
</div>
<div class="mb-3">
<label for="email" class="form-label">Email</label>
<input type="email" name="email" id="email" class="form-control" required>
</div>
<div class="mb-3">
<label for="password" class="form-label">Password</label>
<input type="password" name="password" id="password" class="form-control" required>
</div>
<div class="mb-3">
<label for="role" class="form-label">Role</label>
<select name="role" id="role" class="form-select" required>
<option value="" disabled selected>Select Role</option>
<option value="teacher">Teacher</option>
<option value="student">Student</option>
</select>
</div>
<button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>

<!-- Links -->
<div class="mb-3">
<a href="/tope-portal/admin/student_crud/index.php" class="btn btn-info btn-sm">Add Student</a>
<a href="/tope-portal/admin/subjects_create.php" class="btn btn-info btn-sm">Create Subject</a>
<a href="/tope-portal/admin/subjects_view.php" class="btn btn-info btn-sm">View Subjects</a>
</div>

<!-- List of Users -->
<div class="card p-3 mb-4">
<h4>All Users</h4>
<table class="table table-bordered">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Created At</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$con = mysqli_connect("localhost", "root", "", "tope_portal");
if ($con) {
$sql = "SELECT * FROM users WHERE role != 'superadmin'";
$res = mysqli_query($con, $sql);
if (mysqli_num_rows($res) > 0) {
while ($row = mysqli_fetch_assoc($res)) {
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['username']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= $row['role'] ?></td>
<td><?= $row['is_active'] ?></td>
<td><?= $row['created_at'] ?></td>
<td>
<a class="btn btn-warning btn-sm" href="update.php?id=<?= $row['id'] ?>">Update</a>
<a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php
}}}
?>
</tbody>
</table>
</div>

</div>
</body>
</html>