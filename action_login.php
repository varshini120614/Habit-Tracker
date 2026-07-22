<?php
session_start();
include "db.php"; // connect to DB

// Get form values
$username = $_POST['login_username'];
$password = $_POST['login_password'];

// Check if username exists
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// If user found
if($result->num_rows > 0){
    $row = $result->fetch_assoc();

    // Verify password
if(password_verify($password, $row['password'])){
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['username'] = $row['username'];

    echo "<script>alert('Login Successful!'); window.location.href='dashboard.php';</script>";
    exit();
} else {
    echo "<script>alert('Incorrect password!'); window.location.href='index.php';</script>";
}

}?>
