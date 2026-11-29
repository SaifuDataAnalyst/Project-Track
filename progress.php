<?php
require_once "auth.php";
require_once "db.php";

$sql = "SELECT tasks.*, projects.project_name
        FROM tasks
        INNER JOIN projects ON tasks.project_id = projects.id
        ORDER BY tasks.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Progress Tracking - Project Track</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 { color: #202b46; }

        .progress-box {
            background: white;
            padding: 20px;
            margin: 18px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .progress-bar {
            background: #e5e7eb;
            height: 18px;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }

        .progress-fill {
            background: #3156a3;
            height: 100%;
        }

        .status {
            color: #555;
            margin-top: 8px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Project Progress Tracking</h1>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <?php
                $progress = 0;

                if ($row["status"] === "In Progress") {
                    $progress = 50;
                } elseif ($row["status"] === "Completed") {
                    $progress = 100;
                }
            ?>

            <div class="progress-box">

                <h3><?= htmlspecialchars($row["task_title"]) ?></h3>

                <p>
                    <strong>Project:</strong>
                    <?= htmlspecialchars($row["project_name"]) ?>
                </p>

                <p>
                    <strong>Assigned To:</strong>
                    <?= htmlspecialchars($row["assigned_to"] ?? "") ?>
                </p>

                <div class="progress-bar">
                    <div class="progress-fill"
                         style="width: <?= $progress ?>%;">
                    </div>
                </div>

                <p class="status">
                    Status: <?= htmlspecialchars($row["status"]) ?>
                    | Progress: <?= $progress ?>%
                </p>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No tasks available for progress tracking.</p>

    <?php endif; ?>

</div>
</body>
</html>

<?php $conn->close(); ?>