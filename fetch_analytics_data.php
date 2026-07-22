<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$user_id = $_SESSION['user_id'];

// This ensures we get each day for last 7 days, including days with 0 completions
$query = $conn->prepare("
    SELECT 
        d.date AS log_date,
        COUNT(DISTINCT hl.habit_id) AS completed_count
    FROM (
        SELECT CURDATE() - INTERVAL n DAY AS date
        FROM (
            SELECT 0 AS n UNION ALL SELECT 1 UNION ALL SELECT 2 
            UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
        ) AS x
    ) AS d
    LEFT JOIN habits h 
        ON h.user_id = ?
    LEFT JOIN habit_log hl 
        ON hl.habit_id = h.habit_id
        AND DATE(hl.log_date) = d.date
        AND hl.status = 'Completed'
    GROUP BY d.date
    ORDER BY d.date;
");

$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'date' => $row['log_date'],
        'count' => (int)$row['completed_count']
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
