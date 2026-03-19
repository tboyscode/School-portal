<?php
require_once("../config.php");
session_start();

/* ============================
   SECURITY: TEACHER ONLY
============================ */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../auth/login.php");
    exit();
}

// $teacher_id = $_SESSION['user_id'];
$teacher_id = (int) $_SESSION['user_id'];
$message = "";

/* ============================
   HANDLE FORM SUBMISSION
============================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $subject_id    = $_POST['subject_id'] ?? '';
    $topic_title   = trim($_POST['topic_title'] ?? '');
    $topic_content = trim($_POST['topic_content'] ?? '');
    $term          = $_POST['term'] ?? '';
    $class_level   = $_POST['class_level'] ?? '';
    $department    = $_POST['department'] ?? '';

    if ($subject_id && $topic_title && $topic_content && $term && $class_level && $department) {

        /* ============================
           IMAGE UPLOAD
        ============================ */
        $image_html = "";

        if (!empty($_FILES['images']['name'][0])) {

            $upload_dir = "../uploads/topics/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($_FILES['images']['tmp_name'] as $key => $tmp) {

                $file_ext = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                if (!in_array($file_ext, $allowed)) {
                    continue;
                }

                $new_name = uniqid("topic_", true) . "." . $file_ext;
                $target = $upload_dir . $new_name;

                if (move_uploaded_file($tmp, $target)) {
                    $image_html .= "<br><img src='/tope-portal/uploads/topics/$new_name' style='max-width:100%;margin-top:10px;border-radius:6px;'>";
                }
            }
        }

        $final_content = nl2br(htmlspecialchars($topic_content)) . $image_html;

        // $stmt = $pdo->prepare("
        //     INSERT INTO topics
        //     (subject_id, topic_title, topic_content, term, class_level, department, created_by, created_at)
        //     VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        // ");

        // $stmt->execute([
        //     $subject_id,
        //     $topic_title,
        //     $final_content,
        //     $term,
        //     $class_level,
        //     $department,
        //     $teacher_id
        // ]);

        $stmt = $pdo->prepare("
    INSERT INTO topics 
    (subject_id, topic_title, topic_content, term, class_level, department, teacher_id, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");

$stmt->execute([
    $subject_id,
    $topic_title,
    $final_content,
    $term,
    $class_level,
    $department,
    $teacher_id
]);

        $message = "✅ Topic created successfully!";
    } else {
        $message = "⚠️ Please fill all fields.";
    }
}

/* ============================
   FETCH SUBJECTS
============================ */
$subjects = $pdo->query("SELECT id, subject_name FROM subjects ORDER BY subject_name ASC")->fetchAll();

/* ============================
   FETCH TEACHER TOPICS
============================ */
$topics = $pdo->prepare("
    SELECT t.*, s.subject_name
    FROM topics t
    JOIN subjects s ON t.subject_id = s.id
    WHERE t.created_by = ?
    ORDER BY t.created_at DESC
");
$topics->execute([$teacher_id]);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Topic</title>

    <style>
        body {
            background:#f4f6f9;
            font-family:Arial, sans-serif;
        }
        .container {
            max-width:900px;
            margin:40px auto;
            background:#fff;
            padding:30px;
            border-radius:8px;
            box-shadow:0 4px 10px rgba(0,0,0,.1);
        }
        h2 {
            text-align:center;
            margin-bottom:20px;
        }
        label {
            font-weight:bold;
            display:block;
            margin-top:15px;
        }
        input, select, textarea {
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:5px;
        }
        textarea {
            min-height:140px;
        }
        button {
            margin-top:20px;
            padding:12px;
            width:100%;
            background:#007bff;
            color:#fff;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        button:hover {
            background:#0056b3;
        }
        .message {
            text-align:center;
            font-weight:bold;
            margin-bottom:15px;
        }
        .topic {
            margin-top:30px;
            padding:15px;
            border:1px solid #ddd;
            border-radius:6px;
            background:#fafafa;
        }
        .topic h4 {
            margin:0;
            color:#007bff;
        }
        .meta {
            font-size:13px;
            color:#666;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="container">
<a href="dashboard.php">Go to dashboard</a>
    <h2>Create Topic</h2>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Subject</label>
        <select name="subject_id" required>
            <option value="">-- Select Subject --</option>
            <?php foreach ($subjects as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['subject_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Topic Title</label>
        <input type="text" name="topic_title" required>

        <label>Term</label>
        <select name="term" required>
            <option>First Term</option>
            <option>Second Term</option>
            <option>Third Term</option>
        </select>

        <label>Class Level</label>
        <input type="text" name="class_level" placeholder="JSS1 / SS2" required>

        <label>Department</label>
        <input type="text" name="department" required>

        <label>Topic Notes</label>
        <textarea name="topic_content" placeholder="Write topic notes here..." required></textarea>

        <label>Upload Images</label>
        <input type="file" name="images[]" multiple accept="image/*">

        <button type="submit">Create Topic</button>
    </form>

    <h2>Your Topics</h2>

    <?php if ($topics->rowCount() === 0): ?>
        <p>No topics yet.</p>
    <?php else: ?>
        <?php foreach ($topics as $t): ?>
            <div class="topic">
                <h4><?= htmlspecialchars($t['topic_title']) ?></h4>
                <div class="meta">
                    <?= htmlspecialchars($t['subject_name']) ?> |
                    <?= htmlspecialchars($t['term']) ?> |
                    <?= htmlspecialchars($t['class_level']) ?> |
                    <?= htmlspecialchars($t['department']) ?>
                </div>
                <?= $t['topic_content'] ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
