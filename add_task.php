<?php
require_once "auth.php";
require_once "db.php";

$projects = $conn->query("SELECT id, project_name FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Task - Project Track</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 30px;
        }
        .form-box {
            background: white;
            max-width: 550px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, textarea, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button {
            background: #3156a3;
            color: white;
            border: none;
            padding: 12px 22px;
            margin-top: 22px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Add New Task</h2>

    <form action="save_task.php" method="POST">

        <label>Select Project</label>
        <select name="project_id" required>
            <option value="">Choose Project</option>
            <?php while ($project = $projects->fetch_assoc()): ?>
                <option value="<?= (int)$project['id'] ?>">
                    <?= htmlspecialchars($project['project_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Task Title</label>
        <input type="text" name="task_title" required>

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <label>Assigned To</label>
        <input type="text" name="assigned_to">

        <label>Due Date</label>
        <input type="date" name="due_date">

        <label>Status</label>
        <select name="status">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <button type="submit">Save Task</button>
    </form>
</div>

</body>
</html>