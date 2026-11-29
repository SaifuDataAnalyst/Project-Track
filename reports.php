<?php
require_once "auth.php";
require_once "db.php";

// Total tasks
$total_result = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks"
);
$total_tasks = $total_result->fetch_assoc()["total"];

// Pending tasks
$pending_result = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks WHERE status = 'Pending'"
);
$pending_tasks = $pending_result->fetch_assoc()["total"];

// In Progress tasks
$active_result = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks WHERE status = 'In Progress'"
);
$active_tasks = $active_result->fetch_assoc()["total"];

// Completed tasks
$completed_result = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks WHERE status = 'Completed'"
);
$completed_tasks = $completed_result->fetch_assoc()["total"];

// Completion percentage
$completion = $total_tasks > 0
    ? round(($completed_tasks / $total_tasks) * 100)
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Reports - Project Track</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #25304a;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #00000010;
        }

        .card h3 {
            font-size: 16px;
            color: #667085;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            color: #3156a3;
        }

        .report-box {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 10px;
        }

        .progress-bar {
            background: #e5e7eb;
            height: 22px;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 15px;
        }

        .progress-fill {
            background: #198754;
            height: 100%;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 16px;
            background: #3156a3;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        @media (max-width: 700px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 450px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Project Reports</h1>
    <p>Overview of all project tasks and their current status.</p>

    <div class="cards">

        <div class="card">
            <h3>Total Tasks</h3>
            <p><?= $total_tasks ?></p>
        </div>

        <div class="card">
            <h3>Pending Tasks</h3>
            <p><?= $pending_tasks ?></p>
        </div>

        <div class="card">
            <h3>In Progress Tasks</h3>
            <p><?= $active_tasks ?></p>
        </div>

        <div class="card">
            <h3>Completed Tasks</h3>
            <p><?= $completed_tasks ?></p>
        </div>

    </div>

    <div class="report-box">

        <h2>Overall Task Completion</h2>

        <div class="progress-bar">
            <div class="progress-fill"
                 style="width: <?= $completion ?>%;">
            </div>
        </div>

        <p style="margin-top: 12px;">
            Completion: <strong><?= $completion ?>%</strong>
        </p>

    </div>

    <a href="index.php" class="back-btn">Back to Dashboard</a>

</div>

</body>
</html>

<?php $conn->close(); ?>