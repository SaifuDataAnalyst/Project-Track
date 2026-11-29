<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid project ID.");
}

$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$project = $result->fetch_assoc();
$stmt->close();

if (!$project) {
    exit("Project not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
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

        h2 { color: #202b46; }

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
    <h2>Edit Project</h2>

    <form action="update_project.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($project['id']) ?>">

        <label>Project Name</label>
        <input type="text" name="project_name" required
               value="<?= htmlspecialchars($project['project_name']) ?>">

        <label>Description</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($project['description'] ?? '') ?></textarea>

        <label>Start Date</label>
        <input type="date" name="start_date"
               value="<?= htmlspecialchars($project['start_date'] ?? '') ?>">

        <label>Deadline</label>
        <input type="date" name="deadline"
               value="<?= htmlspecialchars($project['deadline'] ?? '') ?>">

        <label>Status</label>
        <select name="status">
            <option value="Pending" <?= $project['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="In Progress" <?= $project['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
            <option value="Completed" <?= $project['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
        </select>

        <button type="submit">Update Project</button>
    </form>
</div>

</body>
</html>

<?php $conn->close(); ?>