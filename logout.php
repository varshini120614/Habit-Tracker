<?php
session_start();

// If not logged in, just redirect
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Confirm Logout</title>
    <link rel="stylesheet" href="css/logout.css">
</head>
<body>

<div class="logout-box">
    <h2>Are you sure you want to logout?</h2>

    <a href="action_logout.php" class="btn yes-btn">Yes, Logout</a>
    <a href="dashboard.php" class="btn no-btn">Cancel</a>
</div>

</body>
</html>
