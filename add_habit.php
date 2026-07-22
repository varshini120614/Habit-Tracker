<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$habit_name = trim($_POST['habit_name']);
$start_date = $_POST['start_date'];
$end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : NULL;

if ($habit_name && $start_date) {
    $stmt = $conn->prepare("INSERT INTO habits (user_id, habit_name, start_date, end_date, created_at)
                            VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isss", $user_id, $habit_name, $start_date, $end_date);
    $stmt->execute();
    $stmt->close();
}

// ✅ Redirect instead of including dashboard.php
header("Location: dashboard.php");
exit();
?>
