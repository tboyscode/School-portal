<?php
session_start();
require_once("../config.php");

// Make sure student is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$student_name  = $_SESSION['student_name'] ?? "Student";
$student_class = $_SESSION['class'] ?? "";

// Fetch subjects
if (!empty($student_class)) {

    $sql = "
        SELECT * FROM subjects
        WHERE subject_class = :class_exact
           OR subject_class = 'ALL'
           OR (subject_class = 'JSS1-JSS3' AND :class_jss IN ('JSS1','JSS2','JSS3'))
           OR (subject_class = 'SS1-SS3' AND :class_ss IN ('SS1','SS2','SS3'))
        ORDER BY subject_name ASC
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'class_exact' => $student_class,
        'class_jss'   => $student_class,
        'class_ss'    => $student_class
    ]);

    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {
    $subjects = [];
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Dashboard</title>

<style>

/* RESET */

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Poppins",sans-serif;
}

/* BODY */

body{
background:linear-gradient(135deg,#1f242d,#323946);
color:white;
min-height:100vh;
padding:30px;
}

/* HEADER */

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
flex-wrap:wrap;
gap:10px;
}

.header h1{
font-size:26px;
}

.class-tag{
color:#0ef;
font-weight:500;
}

/* LOGOUT BUTTON */

.logout-btn{
padding:8px 14px;
background:#ff4d4d;
border-radius:6px;
text-decoration:none;
color:white;
font-size:14px;
transition:0.3s;
}

.logout-btn:hover{
background:#d93636;
}

/* SEARCH BAR */

.search-box{
margin-bottom:30px;
}

.search-box input{
width:100%;
padding:12px;
border-radius:8px;
border:none;
outline:none;
}

/* SUBJECT GRID */

.subject-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
gap:20px;
}

/* SUBJECT CARD */

.subject-card{
background:#2b313c;
padding:25px 20px;
border-radius:12px;
text-align:center;
text-decoration:none;
color:white;
font-weight:500;
border:2px solid transparent;
transition:0.3s;
}

.subject-card:hover{
border-color:#0ef;
transform:translateY(-4px);
background:#323946;
}

/* NO SUBJECT MESSAGE */

.no-subject{
text-align:center;
padding:30px;
opacity:0.7;
}

/* MOBILE */

@media(max-width:600px){

.header{
flex-direction:column;
align-items:flex-start;
}

}

</style>

</head>

<body>

<div class="header">

<div>
<h1>Welcome, <?php echo htmlspecialchars($student_name); ?></h1>
<p class="class-tag">Class: <?php echo htmlspecialchars($student_class); ?></p>
</div>

<a class="logout-btn" href="../auth/logout.php">Logout</a>

</div>

<h2 style="margin-bottom:20px;">Your Subjects</h2>

<div class="search-box">
<input type="text" placeholder="Search subjects..." id="search">
</div>

<?php if (empty($subjects)): ?>

<p class="no-subject">No subjects found for your class.</p>

<?php else: ?>

<div class="subject-grid" id="subjectList">

<?php foreach ($subjects as $subject): ?>

<a class="subject-card"
href="view_topics.php?subject_id=<?php echo $subject['id']; ?>">

<?php echo htmlspecialchars($subject['subject_name']); ?>

</a>

<?php endforeach; ?>

</div>

<?php endif; ?>

<script>

/* SEARCH FILTER */

const search = document.getElementById("search");
const cards = document.querySelectorAll(".subject-card");

search.addEventListener("keyup", function(){

let value = this.value.toLowerCase();

cards.forEach(card => {

let text = card.innerText.toLowerCase();

card.style.display = text.includes(value) ? "block" : "none";

});

});

</script>

</body>
</html>