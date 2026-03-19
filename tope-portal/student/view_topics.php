<?php
session_start();
require_once("../config.php");

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch subject_id from URL
if (!isset($_GET['subject_id'])) {
    echo "<h3>Invalid request. No subject selected.</h3>";
    exit();
}

$subject_id = intval($_GET['subject_id']);
$student_class = $_SESSION['class'];

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Fetch subject name
$stmt = $pdo->prepare("SELECT subject_name FROM subjects WHERE id = ?");
$stmt->execute([$subject_id]);
$subject = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$subject) {
    echo "<h3>Subject not found.</h3>";
    exit();
}

// Fetch topics for this subject, filtered by student's class and search
if (!empty($search)) {
    $stmt = $pdo->prepare("
        SELECT * FROM topics 
        WHERE subject_id = ? AND class_level = ? AND topic_title LIKE ? 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$subject_id, $student_class, "%$search%"]);
} else {
    $stmt = $pdo->prepare("
        SELECT * FROM topics 
        WHERE subject_id = ? AND class_level = ? 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$subject_id, $student_class]);
}
$topics = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($subject['subject_name']); ?> - Topics</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
        }
        header {
            background: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .container {
            width: 85%;
            margin: 30px auto;
        }
        .search-box {
            text-align: right;
            margin-bottom: 15px;
        }
        .search-box input {
            padding: 7px;
            width: 250px;
        }
        .topic-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .topic-card h3 {
            color: #333;
            margin-bottom: 8px;
        }
        .topic-card small {
            color: #777;
        }
        .view-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 7px 14px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .view-btn:hover {
            background: #0056b3;
        }
        .no-topics {
            text-align: center;
            color: #777;
            font-size: 18px;
            margin-top: 30px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<header>
    <h2><?php echo htmlspecialchars($subject['subject_name']); ?> - Topics</h2>
</header>

<div class="container">

    <div class="search-box">
        <form method="GET" action="">
            <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
            <input type="text" name="search" placeholder="Search topics..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="view-btn">Search</button>
        </form>
    </div>

    <?php if ($topics): ?>
        <?php foreach ($topics as $topic): ?>
            <div class="topic-card">
                <h3><?php echo htmlspecialchars($topic['topic_title']); ?></h3>
                <small>
                    Term: <?php echo htmlspecialchars($topic['term']); ?> |
                    Date: <?php echo date('M d, Y', strtotime($topic['created_at'])); ?>
                </small>
                <br><br>
                <a href="view_topic_content.php?id=<?php echo $topic['id']; ?>" class="view-btn">View Content</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="no-topics">No topics found for this subject.</p>
    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

</div>

</body>
</html>
