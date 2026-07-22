<?php
include("db.php"); // your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['reg_name'];
    $email = $_POST['reg_email'];
    $username = $_POST['reg_username'];
    $password = $_POST['reg_password'];

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL Insert
    $stmt = $conn->prepare("INSERT INTO users (name, email, username, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $username, $hashed_password);

    if($stmt->execute()){
        echo "<script>alert('Registration Successful!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
