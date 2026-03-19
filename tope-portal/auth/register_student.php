<?php
// auth/register_student.php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   // if (!verify_csrf($_POST['_csrf'] ?? '')) { flash_set('error','Invalid CSRF'); header('Location: register_student.php'); exit; }

    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $class = $_POST['class'] ?? '';
    $department = $_POST['department'] ?: null;

    if ($password !== $confirm) { flash_set('error','Passwords do not match'); header('Location: register_student.php'); exit; }
    if (empty($name) || empty($username) || empty($password) || empty($class)) { flash_set('error','Fill all required fields'); header('Location: register_student.php'); exit; }

    // unique username
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username'=>$username]);
    if ($stmt->fetch()) { flash_set('error','Username already taken'); header('Location: register_student.php'); exit; }

    $pwHash = password_hash($password, PASSWORD_DEFAULT);
    $check = $pdo->prepare("SELECT id FROM users WHERE email=? OR username=?");
$check->execute([$email, $username]);

if($check->rowCount() > 0){
    echo "<script>alert('User already exists!');window.location='add_user.php';</script>";
    exit();
}

    $insert = $pdo->prepare('INSERT INTO users (name,username,password,role,class,department,is_active) VALUES (:name,:username,:pw,"student",:class,:dept,1)');
    $insert->execute(['name'=>$name,'username'=>$username,'pw'=>$pwHash,'class'=>$class,'dept'=>$department]);

   // flash_set('success','Student registered. You can login.');
    header('Location: login.php'); exit;
}

$token = csrf_token();
?>
<!doctype html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register Student</title>

<style>

*{
box-sizing:border-box;
margin:0;
padding:0;
font-family:"Poppins",sans-serif;
}

body{
background:linear-gradient(135deg,#1f242d,#323946);
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
}

/* form container */
.form-box{
width:90%;
max-width:700px;
padding:35px;
border-radius:12px;
border:2px solid #0ef;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
color:white;
}

/* title */
h2{
text-align:center;
margin-bottom:25px;
}

/* grid layout */
.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

/* full width fields */
.full{
grid-column:span 2;
}

/* labels */
label{
display:block;
margin-bottom:5px;
font-weight:500;
}

/* inputs */
input, select{
width:100%;
padding:10px;
border-radius:8px;
border:1px solid #ccc;
outline:none;
}

/* focus */
input:focus, select:focus{
border-color:#0ef;
box-shadow:0 0 5px #0ef;
}

/* button */
button{
width:100%;
padding:12px;
background:#0ef;
border:none;
border-radius:8px;
font-weight:bold;
cursor:pointer;
margin-top:10px;
}

button:hover{
background:#00c3d6;
}

/* back link */
.back{
color:#0ef;
text-decoration:none;
font-size:14px;
display:inline-block;
margin-bottom:15px;
}

/* alerts */
.alert{
padding:10px;
border-radius:6px;
margin-bottom:15px;
}

.alert-danger{
background:#ff4d4d;
}

.alert-success{
background:#28a745;
}

/* mobile */
@media(max-width:600px){

.form-grid{
grid-template-columns:1fr;
}

.full{
grid-column:span 1;
}

}

</style>

</head>

<body>

<div class="form-box">

<a href="../index.php" class="back">← Back to homepage</a>

<h2>Register (Student)</h2>

<?php if ($m=flash_get('error')): ?>
<div class="alert alert-danger"><?=htmlspecialchars($m)?></div>
<?php endif; ?>

<?php if ($m=flash_get('success')): ?>
<div class="alert alert-success"><?=htmlspecialchars($m)?></div>
<?php endif; ?>

<form method="POST">

<input type="hidden" name="_csrf" value="<?=htmlspecialchars($token)?>">

<div class="form-grid">

<div>
<label>Name</label>
<input name="name" required>
</div>

<div>
<label>Username</label>
<input name="username" required>
</div>

<div>
<label>Password</label>
<input type="password" name="password" required>
</div>

<div>
<label>Confirm Password</label>
<input type="password" name="confirm_password" required>
</div>

<div>
<label>Class</label>
<select name="class" required>
<option value="JS1">JS1</option>
<option value="JS2">JS2</option>
<option value="JS3">JS3</option>
<option value="SS1">SS1</option>
<option value="SS2">SS2</option>
<option value="SS3">SS3</option>
</select>
</div>

<div>
<label>Department</label>
<select name="department">
<option value="">--</option>
<option value="Science">Science</option>
<option value="Art">Art</option>
<option value="Commercial">Commercial</option>
</select>
</div>

<div class="full">
<button type="submit">Register Now!</button>
</div>

</div>

</form>

</div>

</body>
</html>