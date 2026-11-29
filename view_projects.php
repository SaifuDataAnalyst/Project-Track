<?php
require_once "auth.php";
require_once "db.php";

$result = $conn->query("SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Projects - Project Track</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            padding: 30px;
            color: #202b46;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #202b46;
        }

        .add-btn, .edit-btn, .back-btn {
            display: inline-block;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px 0;
        }

        .add-btn {
            background: #3156a3;
        }

        .edit-btn {
            background: #198754;
        }

        .back-btn {
            background: #667085;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 15px;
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

        tr:nth-child(even) {
            background: #f8f9fc;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @media (max-width: 700px) {
            .container {
                overflow-x: auto;
            }

            table {
                min-width: 850px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>All Projects</h1>

    <a class="add-btn" href="add_project.php">
        + Add New Project
    </a>

    <a class="back-btn" href="index.php">
        Back to Dashboard
    </a>

    <table>
        <tr>
            <th>ID</th>
            <th>Project Name</th>
            <th>Description</th>
            <th>Start Date</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?= (int)$row["id"] ?></td>

                    <td>
                        <?= htmlspecialchars($row["project_name"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["description"] ?? "") ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["start_date"] ?? "") ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["deadline"] ?? "") ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["status"]) ?>
                    </td>

                    <td>
                        <a class="edit-btn"
                           href="edit_project.php?id=<?= (int)$row['id'] ?>">
                            Edit
                        </a>

                        <form action="delete_project.php"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this project?');"
                              style="display:inline;">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$row['id'] ?>">

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">No projects found.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>

<?php
$conn->close();
?>