<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch data for initial page load (last 7 days)
$query = $conn->prepare("
    SELECT d.date AS log_date,
           COUNT(DISTINCT hl.habit_id) AS completed_count
    FROM (
        SELECT CURDATE() - INTERVAL n DAY AS date
        FROM (
            SELECT 0 AS n UNION ALL SELECT 1 UNION ALL SELECT 2 
            UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
        ) AS x
    ) AS d
    LEFT JOIN habit_log hl 
        ON hl.log_date = d.date 
        AND hl.status = 'Completed'
    INNER JOIN habits h 
        ON hl.habit_id = h.habit_id 
        AND h.user_id = ?
    GROUP BY d.date
    ORDER BY d.date;
");
$query->bind_param("i", $user_id);


$query->execute();
$result = $query->get_result();

$dates = [];
$counts = [];

while ($row = $result->fetch_assoc()) {
    $dates[] = $row['log_date'];
    $counts[] = (int)$row['completed_count'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Analytics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        body {
            background-color: #f9d7de;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 800px;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .nav-link {
            text-decoration: none;
            font-weight: bold;
            color: #2f4f4f;
        }

        .nav-link.active {
            border-bottom: 2px solid #2f4f4f;
        }

        .logout {
            color: #b22222;
        }

        h2 {
            color: #2f4f4f;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <a href="dashboard.php" class="nav-link">Dashboard</a>
        <a href="analytics.php" class="nav-link active">Analytics</a>
        <a href="logout.php" class="nav-link logout">Logout</a>
    </div>

    <h2>Your Daily Habit Completion (Last 7 Days)</h2>

    <div style="width: 80%; max-width: 700px; height: 500px; margin: 0 auto;">
        <canvas id="completionChart"></canvas>
    </div>


</div>

<script>
const ctx = document.getElementById('completionChart').getContext('2d');
let chart;

// function to load chart data from server
async function loadChartData() {
    const response = await fetch('fetch_analytics_data.php');
    const data = await response.json();

    const labels = data.map(item => item.date);
    const counts = data.map(item => item.count);

    if (chart) chart.destroy();

    chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Habits Completed',
                data: counts,
                backgroundColor: '#e75480', // dark pink
                borderColor: '#c7436c',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
           scales: {
                y: {
                    beginAtZero: true,
                    min: 0,
                    max: 15,
                    ticks: {
                         stepSize: 1,
                         callback: value => value, // show every tick
                         autoSkip: false           // DON'T skip tick labels
                    },
                    title: {
                         display: true,
                         text: 'Habits Completed',
                         font: { weight: 'bold' }
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Date',
                        font: { weight: 'bold' }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#2f4f4f'
                    }
                },
                tooltip: {
                    backgroundColor: '#e75480',
                    titleColor: '#fff',
                    bodyColor: '#fff'
                }
            }
        }
    });
}

// Load initially and refresh every 5 seconds
loadChartData();
</script>

</body>
</html>
