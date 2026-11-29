<?php
require_once "auth.php";
require_once "db.php";

// Total projects
$project_result = $conn->query("SELECT COUNT(*) AS total FROM projects");
$total_projects = $project_result->fetch_assoc()["total"];

// Active tasks
$active_result = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks WHERE status = 'In Progress'"
);
$active_tasks = $active_result->fetch_assoc()["total"];

// Completed tasks
$completed_result = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks WHERE status = 'Completed'"
);
$completed_tasks = $completed_result->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Track - Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #25304a;
        }

        header {
            background: #202b46;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 { font-size: 24px; }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
        }

        .container { padding: 35px; }

        .welcome { margin-bottom: 28px; }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        .card h3 {
            color: #667085;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .card h1 {
            font-size: 32px;
            color: #3156a3;
        }

        .section {
            background: white;
            margin-top: 25px;
            padding: 25px;
            border-radius: 12px;
        }

        .section h2 { margin-bottom: 12px; }

        @media (max-width: 650px) {
            .cards { grid-template-columns: 1fr; }

            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a { margin: 0 8px; }

            .container { padding: 20px; }
        }
    </style>
</head>

<body>

<header>
    <h2>Project Track</h2>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="view_projects.php">Projects</a>
        <a href="view_tasks.php">Tasks</a>
        <a href="view_members.php">Team</a>
        <a href="progress.php">Progress</a>
        <a href="reports.php">Reports</a>
        <a href="profile.php">My Profile</a>
        <a href="change_password.php">Change Password</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <div class="welcome">
        <h1>
            Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!
        </h1>
        <p>Manage your projects, tasks and teams in one place.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Projects</h3>
            <h1><?= $total_projects ?></h1>
        </div>

        <div class="card">
            <h3>Active Tasks</h3>
            <h1><?= $active_tasks ?></h1>
        </div>

        <div class="card">
            <h3>Completed Tasks</h3>
            <h1><?= $completed_tasks ?></h1>
        </div>

    </div>

    <div class="section">
        <h2>Project Overview</h2>
        <p>Your project progress will appear in the Progress section.</p>
    </div>

</div>

</body>
</html>

<?php $conn->close(); ?>