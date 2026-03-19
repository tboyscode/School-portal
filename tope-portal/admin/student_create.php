<?php
$status = "failed";
$message = "unknown";
if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['role']) && !empty($_POST['class']) && !empty($_POST['department']) ) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], algo: PASSWORD_DEFAULT);  
    $role = $_POST['role'];
    $class = $_POST['class'];
    $department = $_POST['department'];

 $con = mysqli_connect(hostname: "localhost", username: "root", password:"", database:"tope_portal");
 if ($con) {
    $sql = "INSERT INTO users (name, username, password, role, class, department) Values ('".$name."', '".$username."', '".$password."', '".$role."', '".$class."', '".$department."')";
    if(mysqli_query($con, $sql)){
        if (mysqli_affected_rows($con)) {
            $status = "success";
            $message = "User added Successfully";
        } else $message = "Failed to add user";
    }else $message = "Failed to add user";
    }  else $message = "Database Connection Failed";
}
 else $message = "All fields are required";

 header("location: dashboard.php?status=".$status."$$message=" . $message);
?>