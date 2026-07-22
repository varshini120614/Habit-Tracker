<?php
session_start();
include("db.php"); // your DB connection, must set $conn (mysqli)

// redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
date_default_timezone_set('Asia/Kolkata');

// -------------------- TOTAL & COMPLETED (daily) --------------------
$totalStmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM habits
    WHERE user_id = ?
    AND start_date <= CURDATE()
    AND (end_date IS NULL OR end_date >= CURDATE())
");
$totalStmt->bind_param("i", $user_id);
$totalStmt->execute();
$total = $totalStmt->get_result()->fetch_assoc();
$totalHabits = (int)$total['total'];

$completedStmt = $conn->prepare("
    SELECT COUNT(DISTINCT hl.habit_id) AS completed
    FROM habit_log hl
    JOIN habits h ON hl.habit_id = h.habit_id
    WHERE h.user_id = ?
    AND hl.status = 'Completed'
    AND DATE(hl.log_date) = CURDATE()
    AND h.start_date <= CURDATE()
    AND (h.end_date IS NULL OR h.end_date >= CURDATE())
");
$completedStmt->bind_param("i", $user_id);
$completedStmt->execute();
$completed = $completedStmt->get_result()->fetch_assoc();
$completedHabits = (int)$completed['completed'];

$progressPercent = ($totalHabits > 0) ? round(($completedHabits / $totalHabits) * 100) : 0;

// -------------------- FETCH HABITS VISIBLE TODAY --------------------
$habitsStmt = $conn->prepare("
    SELECT h.*,
    (SELECT status FROM habit_log WHERE habit_id = h.habit_id AND DATE(log_date) = CURDATE() LIMIT 1) AS today_status
    FROM habits h
    WHERE h.user_id = ?
    AND h.start_date <= CURDATE()
    AND (h.end_date IS NULL OR h.end_date >= CURDATE())
    ORDER BY h.created_at DESC
");
$habitsStmt->bind_param("i", $user_id);
$habitsStmt->execute();
$habitsResult = $habitsStmt->get_result();

$habits = [];
while ($r = $habitsResult->fetch_assoc()) {
    $r['today_status'] = ($r['today_status'] === 'Completed') ? 'Completed' : null;
    $habits[] = $r;
}

$completedCorrect = 0;
foreach ($habits as $h) {
    if (isset($h['today_status']) && $h['today_status'] === 'Completed') $completedCorrect++;
}
$progressPercent = ($totalHabits > 0) ? round(($completedCorrect / $totalHabits) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    
</head>
<body>

<div class="container">

    <!-- header -->
    <div class="header">
        <a href="dashboard.php" class="nav-link active">Dashboard</a>
        <a href="analytics.php" class="nav-link">Analytics</a>
        <a href="logout.php" class="nav-link logout">Logout</a>
    </div>

    <h2>Your Habits</h2>

    <button class="add-habit-btn" type="button" onclick="openHabitModal()">+ Add Habit</button>

    <!-- PROGRESS -->
    <div class="progress-wrapper">
        <p class="progress-text">
            Completed Today: <strong><?php echo $completedCorrect; ?></strong> / <?php echo $totalHabits; ?>
        </p>
        <div class="progress-container" aria-hidden="true">
    <div class="progress-bar" id="progressBar" style="width: <?php echo $progressPercent; ?>%;"></div>
</div>

    </div>

    <!-- HABIT CARDS -->
    <div class="habit-card-container">
        <?php if (count($habits) > 0): ?>
            <?php foreach ($habits as $row): ?>
                <div class="habit-card <?php if (isset($row['today_status']) && $row['today_status'] === 'Completed') echo 'completed-card'; ?>">
                    <h3><?php echo htmlspecialchars($row['habit_name'], ENT_QUOTES); ?></h3>

                    <div class="habit-dates">
                        <p><strong>Start:</strong> <?php echo htmlspecialchars($row['start_date']); ?></p>
                        <?php if (!empty($row['end_date'])): ?>
                        <p><strong>End:</strong> <?php echo htmlspecialchars($row['end_date']); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (isset($row['today_status']) && $row['today_status'] === 'Completed'): ?>
                        <p style="color:#2e7d32; font-weight:600; margin:0 0 8px;">Completed Today</p>
                        <button class="mark-btn" disabled>Completed</button>
                    <?php else: ?>
                        <form action="mark_completed.php" method="POST" style="margin:0;">
                            <input type="hidden" name="habit_id" value="<?php echo (int)$row['habit_id']; ?>">
                            <button type="submit" class="mark-btn">Mark Completed</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="margin-top:18px;">No active habits for today. Add one using <strong>+ Add Habit</strong>.</p>
        <?php endif; ?>
    </div>

</div>

<!-- ADD HABIT MODAL -->
<div id="addHabitModal" class="modal" style="display:none;">
    <div class="modal-content" role="dialog" aria-modal="true">
        <h3>Add New Habit</h3>
        <form action="add_habit.php" method="POST" class="habit-form">
            <label>Habit Name</label>
            <input type="text" name="habit_name" required>

            <label>Start Date</label>
            <input type="date" name="start_date" required>

            <label>End Date (optional)</label>
            <input type="date" name="end_date" placeholder="YYYY-MM-DD">

            <button class="mark-btn" type="submit" style="width:100%; margin-top:12px;">Add Habit</button>
            <button type="button" class="mark-btn" style="background:#ccc; margin-top:8px; width:100%;" onclick="closeHabitModal()">Cancel</button>
        </form>
    </div>
</div>

<script>
// modal helpers
function openHabitModal(){ document.getElementById('addHabitModal').style.display='block'; }
function closeHabitModal(){ document.getElementById('addHabitModal').style.display='none'; }

// Animate progress bar smoothly after page loads
window.addEventListener('DOMContentLoaded', () => {
    const bar = document.getElementById('progressBar');
    const finalWidth = bar.style.width;
    bar.style.width = '0%';
    setTimeout(() => {
        bar.style.width = finalWidth;
    }, 150);
});
</script>

</body>
</html>
