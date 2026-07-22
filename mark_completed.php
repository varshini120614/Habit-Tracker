<?php
session_start();
include("db.php");

// If user not logged in, redirect
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if habit_id was submitted
if(!isset($_POST['habit_id'])){
    die("No habit selected.");
}

$habit_id = intval($_POST['habit_id']);

// STEP 1: Verify that this habit belongs to the logged user
$check = $conn->prepare("SELECT * FROM habit_log WHERE habit_id = ? AND DATE(log_date) = CURDATE()");
$check->bind_param("i", $habit_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    $insert = $conn->prepare("INSERT INTO habit_log (habit_id, log_date, status) VALUES (?, NOW(), 'Completed')");
    $insert->bind_param("i", $habit_id);
    $insert->execute();
}

// STEP 2: Insert or update completion log for today
$today = date("Y-m-d");

$query = $conn->prepare("
    INSERT INTO habit_log (habit_id, log_date, status)
    VALUES (?, ?, 'Completed')
    ON DUPLICATE KEY UPDATE status = 'Completed'
");

$query->bind_param("is", $habit_id, $today);
$query->execute();

// STEP 3: Redirect back to dashboard
header("Location: dashboard.php?completed=1");
exit();
?>
