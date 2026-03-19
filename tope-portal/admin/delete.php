<?php
$status = "failed";
$message = "unknown";
if (!empty($_REQUEST['id'])) {
    $id = $_REQUEST['id'];
    $con = mysqli_connect(hostname: "localhost", username: "root", password:"", database:"tope_portal");
 if ($con) {
    $sql = "DELETE FROM users WHERE id=$id";
    if (mysqli_query($con,$sql)) {
        if (mysqli_affected_rows($con)) {
            $status = "success";
            $message = "User deleted successfully";
            } else $message = "Failed to delete user";
        }else $message = "Failed to delete user";
    }  else $message = "Database Connection Failed";
} else $message = "All fields are required";

header("location: dashboard.php?status=" .$status . "&&message=" . $message);
 