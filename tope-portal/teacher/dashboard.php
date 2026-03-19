<?php
session_start();
require_once("../config.php");

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $_SESSION['role'] !== 'teacher') {
    header("Location: ../auth/login.php");
    exit();
}

if ($user['is_active'] !== 1) {
    echo "<script>alert('Account not approved by admin'); window.location='../auth/login.php';</script>";
    exit();
}

$message = "";
$stmt = $pdo->prepare("SELECT id, subject_name FROM subjects ORDER BY subject_name ASC");
$stmt->execute();
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['delete'])) {
    $topic_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM topics WHERE id = :id AND teacher_id = :teacher_id");
    $stmt->execute([':id' => $topic_id, ':teacher_id' => $_SESSION['user_id']]);
    $message = "<p style='color:red;'>🗑️ Topic deleted successfully!</p>";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject_id = $_POST['subject_id'];
    $topic_title = trim($_POST['topic_title']);
    $topic_content = $_POST['topic_content'];
    $term = $_POST['term'];
    $class_level = $_POST['class_level'];
    $department = $_POST['department'];
    $teacher_id = $_SESSION['user_id'];
    $topic_id = !empty($_POST['topic_id']) ? (int)$_POST['topic_id'] : null;

    if (!empty($subject_id) && !empty($topic_title) && !empty($term)) {
        if ($topic_id) {
            $stmt = $pdo->prepare("UPDATE topics SET subject_id=:subject_id, topic_title=:topic_title, topic_content=:topic_content, term=:term, class_level=:class_level, department=:department, updated_at=NOW() WHERE id=:id AND teacher_id=:teacher_id");
            $stmt->execute([
                ':subject_id' => $subject_id,
                ':topic_title' => $topic_title,
                ':topic_content' => $topic_content,
                ':term' => $term,
                ':class_level' => $class_level,
                ':department' => $department,
                ':id' => $topic_id,
                ':teacher_id' => $teacher_id
            ]);
            $message = "<p style='color: #0ef;'>✅ Topic updated successfully!</p>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO topics (subject_id, topic_title, topic_content, term, class_level, department, teacher_id, created_at) VALUES (:subject_id, :topic_title, :topic_content, :term, :class_level, :department, :teacher_id, NOW())");
            $stmt->execute([
                ':subject_id' => $subject_id,
                ':topic_title' => $topic_title,
                ':topic_content' => $topic_content,
                ':term' => $term,
                ':class_level' => $class_level,
                ':department' => $department,
                ':teacher_id' => $teacher_id
            ]);
            $message = "<p style='color: #0ef;'>✅ Topic created successfully!</p>";
        }
    }
}

$stmt = $pdo->prepare("SELECT t.*, s.subject_name FROM topics t JOIN subjects s ON t.subject_id = s.id WHERE t.teacher_id = :teacher_id ORDER BY t.created_at DESC");
$stmt->execute([':teacher_id' => $_SESSION['user_id']]);
$topics = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Dashboard - Manage Topics</title>

<script src="https://cdn.tiny.cloud/1/fc7fjw5ja4bpabesul7y1f8xdfmgfn8ji7x24nojl9axfv97/tinymce/8/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#topic_content',
    plugins: ['anchor','autolink','link','lists','searchreplace','table','wordcount'],
    toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent'
});

function editTopic(topic) {
    document.getElementById('topic_id').value = topic.id;
    document.getElementById('subject_id').value = topic.subject_id;
    document.getElementById('topic_title').value = topic.topic_title;
    if (tinymce.get('topic_content')) {
        tinymce.get('topic_content').setContent(topic.topic_content);
    }
    document.getElementById('term').value = topic.term;
    document.getElementById('class_level').value = topic.class_level;
    document.getElementById('department').value = topic.department;
    window.scrollTo({top: 0, behavior: 'smooth'});
}
</script>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{background:linear-gradient(135deg,#1f242d,#323946);color:white;min-height:100vh;padding:20px;}
.container{max-width:900px;margin:auto;}
.card{background:#2b313c;padding:25px;border-radius:12px;margin-bottom:30px;box-shadow:0 5px 15px rgba(0,0,0,0.2);}
h2{margin-bottom:20px;color:#0ef;}
label{display:block;margin:8px 0;font-weight:500;}
input, select, textarea{width:100%;padding:10px;border-radius:8px;border:1px solid #555;background:#1f242d;color:white;outline:none;}
input:focus, select:focus, textarea:focus{border-color:#0ef;box-shadow:0 0 5px #0ef;}
button, a.btn{background:#0ef;color:black;padding:10px 14px;border:none;border-radius:8px;cursor:pointer;text-decoration:none;font-weight:bold;margin-right:5px;transition:0.3s;}
button:hover, a.btn:hover{background:#0056b3;color:white;}
.topic-card{background:#2b313c;padding:20px;border-radius:10px;margin-bottom:15px;box-shadow:0 2px 10px rgba(0,0,0,0.2);}
.topic-card h3{margin-bottom:5px;color:#0ef;}
.topic-card small{color:#ccc;}
.topic-actions{margin-top:10px;}
@media(max-width:600px){.container{padding:10px;}}
</style>

</head>
<body>

<div class="container">
<h2>Welcome, <?=htmlspecialchars($user['name']);?></h2>
<?= $message ?>

<form action="./logout.php">
<button>
    Logout
</button>
</form>

<div class="card">
<form method="POST">
<input type="hidden" id="topic_id" name="topic_id">
<label>Subject:</label>
<select id="subject_id" name="subject_id" required>
<option value="">Select Subject</option>
<?php foreach($subjects as $subject): ?>
<option value="<?= $subject['id']; ?>"><?= htmlspecialchars($subject['subject_name']); ?></option>
<?php endforeach; ?>
</select>

<label>Topic Title:</label>
<input type="text" id="topic_title" name="topic_title" required>

<label>Topic Content / Notes:</label>
<textarea id="topic_content" name="topic_content"></textarea>

<label>Term:</label>
<select id="term" name="term" required>
<option value="First Term">First Term</option>
<option value="Second Term">Second Term</option>
<option value="Third Term">Third Term</option>
</select>

<label>Class:</label>
<select id="class_level" name="class_level" required>
<option value="JSS1">JSS1</option>
<option value="JSS2">JSS2</option>
<option value="JSS3">JSS3</option>
<option value="SS1">SS1</option>
<option value="SS2">SS2</option>
<option value="SS3">SS3</option>
</select>

<label>Department:</label>
<select id="department" name="department" required>
<option value="None">None</option>
<option value="Science">Science</option>
<option value="Art">Art</option>
<option value="Commercial">Commercial</option>
</select>

<button type="submit">Save Topic</button>
</form>
</div>

<h2>Your Topics</h2>

<?php foreach($topics as $topic): ?>
<div class="topic-card">
<h3><?=htmlspecialchars($topic['topic_title']);?></h3>
<small>
<b>Subject:</b> <?=htmlspecialchars($topic['subject_name']);?> |
<b>Term:</b> <?=htmlspecialchars($topic['term']);?> |
<b>Class:</b> <?=htmlspecialchars($topic['class_level']);?> |
<b>Department:</b> <?=htmlspecialchars($topic['department']);?>
</small>
<div style="margin-top:10px;"><?= $topic['topic_content']; ?></div>
<div class="topic-actions">
<a href="javascript:void(0);" class="btn" onclick='editTopic(<?=json_encode($topic)?>)'>✏️ Edit</a>
<a href="?delete=<?= $topic['id'] ?>" class="btn" style="background:red;" onclick="return confirm('Are you sure you want to delete this topic?')">🗑️ Delete</a>
</div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>