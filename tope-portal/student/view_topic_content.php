<?php
session_start();
require_once("../config.php");

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "<h3>Invalid request.</h3>";
    exit();
}

$topic_id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM topics WHERE id = ?");
$stmt->execute([$topic_id]);
$topic = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$topic) {
    echo "<h3>Topic not found.</h3>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($topic['topic_title']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }
        .topic-content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #007bff;
        }
        .back {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="topic-content">
        <h2><?php echo htmlspecialchars($topic['topic_title']); ?></h2>
        <p><strong>Term:</strong> <?php echo htmlspecialchars($topic['term']); ?></p>
        <p><strong>Created:</strong> <?php echo date('M d, Y', strtotime($topic['created_at'])); ?></p>
        <hr>
        <div><?php echo $topic['topic_content']; ?></div>
    </div>

    <a href="javascript:history.back()" class="back">← Back</a>
</body>
</html>
