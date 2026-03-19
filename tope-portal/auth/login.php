<?php
session_start();

// Redirect if already logged in
/*if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'teacher':
            header("Location: ../teacher/dashboard.php");
            exit();
        case 'admin':
            header("Location: ../admin/dashboard.php");
            exit();
        case 'student':
            header("Location: ../student/dashboard.php");
            exit();
    }
}*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - TOPE Portal</title>
    <style>
        /* ==== GENERAL RESET ==== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1f242d, #323946);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* ==== LOGIN CONTAINER ==== */
        .container {
            border: #0ef 3px solid;
            background: transparent;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 360px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            margin-bottom: 25px;
            color: #fff;
        }

        label {
            display: block;
            text-align: left;
            font-weight: 500;
            color: #fff;
            margin: 10px 0 5px;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #0ef;
            border: none;
            border-radius: 8px;
            color: black;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        p {
            margin-top: 15px;
            color: #fff;
            font-size: 14px;
        }

        a {
            color: #0ef;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .error {
            background: #ffe5e5;
            color: #c0392b;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        #class-group {
            margin-top: 10px;
        }

        .back{
            color: #fff;
            margin-top: -38rem;
        }
    </style>
</head>
<body>
    <a href="../index.php" class="back">Back to homepage</a>
    <div class="container">
        <h2>Login</h2>

        <form action="login_process.php" method="POST">
            <?php if (!empty($error)) : ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>

            <label>Email or Username</label>
            <input type="text" name="email_username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Role</label>
            <select name="role" id="role" onchange="toggleFields()" required>
                <option value="">Select Role</option>
                <option value="superadmin">Admin</option>
                <option value="teacher">Teacher</option>
                <option value="student">Student</option>
            </select>

            <div id="class-group" style="display: none;">
                <label>Class</label>
                <select name="class" id="class" onchange="checkClass()">
                    <option value="">Select Class</option>
                    <option value="JSS1">JSS1</option>
                    <option value="JSS2">JSS2</option>
                    <option value="JSS3">JSS3</option>
                    <option value="SS1">SS1</option>
                    <option value="SS2">SS2</option>
                    <option value="SS3">SS3</option>
                </select>
            </div>

            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? Signup as a 
            <a href="register_teacher.php">Teacher</a> or 
            <a href="register_student.php">Student</a>
        </p>
        <p>Forgot password? Click <a href="/tope-portal/forgot-password.php">here</a></p>
    </div>

    <script>
        function toggleFields() {
            const role = document.getElementById("role").value;
            const classGroup = document.getElementById("class-group");
            const deptGroup = document.getElementById("department-group");
            const classSelect = document.getElementById("class");

            if (role === "student") {
                classGroup.style.display = "block";
                checkClass();
            } else {
                classGroup.style.display = "none";
                if (deptGroup) deptGroup.style.display = "none";
            }
        }

        function checkClass() {
            const classValue = document.getElementById("class").value;
            const deptGroup = document.getElementById("department-group");
            if (deptGroup) {
                deptGroup.style.display = 
                    (classValue === "SS1" || classValue === "SS2" || classValue === "SS3") 
                    ? "block" : "none";
            }
        }
    </script>
</body>
</html>
