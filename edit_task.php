<?php
require_once "auth.php";
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid task ID.");
}

$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$task = $result->fetch_assoc();
$stmt->close();

if (!$task) {
    exit("Task not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Task - Project Track</title>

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

    <h2>Edit Task</h2>

    <form action="update_task.php" method="POST">

        <input type="hidden" name="id"
               value="<?= (int)$task['id'] ?>">

        <label>Task Title</label>
        <input type="text" name="task_title" required
               value="<?= htmlspecialchars($task['task_title']) ?>">

        <label>Description</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>

        <label>Assigned To</label>
        <input type="text" name="assigned_to"
               value="<?= htmlspecialchars($task['assigned_to'] ?? '') ?>">

        <label>Due Date</label>
        <input type="date" name="due_date"
               value="<?= htmlspecialchars($task['due_date'] ?? '') ?>">

        <label>Status</label>
        <select name="status">
            <option value="Pending" <?= $task['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="In Progress" <?= $task['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
            <option value="Completed" <?= $task['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
        </select>

        <button type="submit">Update Task</button>

    </form>

</div>
</body>
</html>

<?php $conn->close(); ?>