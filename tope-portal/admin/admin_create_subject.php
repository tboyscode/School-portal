<?php
require_once("../config.php");
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectName = trim($_POST['subject_name']);
    $class = isset($_POST['class']) && $_POST['class'] !== '' ? trim($_POST['class']) : null;

    if ($subjectName !== '') {
        // prevent duplicates (case-insensitive)
        $check = $pdo->prepare("SELECT COUNT(*) FROM subjects WHERE LOWER(TRIM(subject_name)) = LOWER(TRIM(:name))");
        $check->execute([':name' => $subjectName]);
        if ($check->fetchColumn() > 0) {
            $message = "Subject already exists.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, class) VALUES (:name, :class)");
            $stmt->execute([
                ':name' => ucwords($subjectName),
                ':class' => $class
            ]);
            $message = "Subject created.";
        }
    } else {
        $message = "Please enter subject name.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Create Subject</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            width: 320px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background: #0056b3;
        }
        p {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <a href="dashboard.php">Back to admin dashboard</a>

    <h2>Admin: Create New Subject</h2>
    <?= $message ?>
    <form method="POST">
        <label>Subject Name:</label>
        <input type="text" name="subject_name" placeholder="Enter subject name..." required>
        <!--<input type="" name="class" placeholder="Enter class..." required>-->
        <select name="class" id="">
            <option value="JSS1">JSS1</option>
            <option value="JSS2">JSS2</option>
            <option value="JSS3">JSS3</option>
            <option value="SS1">SS1</option>
            <option value="SS2">SS2</option>
            <option value="SS3">SS3</option>
        </select>
        <button type="submit">Create Subject</button>
    </form>
</body>
</html>
