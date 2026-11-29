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
    <title>View Tasks - Project Track</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 30px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        h1 { color: #202b46; }

        .add-btn, .edit-btn {
            display: inline-block;
            color: white;
            padding: 9px 14px;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px 0;
        }

        .add-btn { background: #3156a3; }
        .edit-btn { background: #198754; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #202b46;
            color: white;
        }

        tr:nth-child(even) { background: #f8f9fc; }
    </style>
</head>

<body>
<div class="container">

    <h1>All Tasks</h1>

    <a class="add-btn" href="add_task.php">+ Add New Task</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Project</th>
            <th>Task Title</th>
            <th>Description</th>
            <th>Assigned To</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row["id"] ?></td>
                    <td><?= htmlspecialchars($row["project_name"]) ?></td>
                    <td><?= htmlspecialchars($row["task_title"]) ?></td>
                    <td><?= htmlspecialchars($row["description"] ?? "") ?></td>
                    <td><?= htmlspecialchars($row["assigned_to"] ?? "") ?></td>
                    <td><?= htmlspecialchars($row["due_date"] ?? "") ?></td>
                    <td><?= htmlspecialchars($row["status"]) ?></td>

                    <td>
                        <a class="edit-btn"
                           href="edit_task.php?id=<?= (int)$row['id'] ?>">
                            Edit
                        </a>

                        <form action="delete_task.php" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this task?');"
                              style="display:inline;">

                            <input type="hidden" name="id"
                                   value="<?= (int)$row['id'] ?>">

                            <button type="submit"
                                    style="background:#dc3545;color:white;padding:9px 14px;border:0;border-radius:5px;cursor:pointer;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8">No tasks found.</td>
            </tr>
        <?php endif; ?>

    </table>

</div>
</body>
</html>

<?php $conn->close(); ?>