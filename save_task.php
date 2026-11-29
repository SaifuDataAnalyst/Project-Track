<?php
require_once "auth.php";
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$project_id = filter_input(INPUT_POST, "project_id", FILTER_VALIDATE_INT);
$task_title = trim($_POST["task_title"] ?? "");
$description = trim($_POST["description"] ?? "");
$assigned_to = trim($_POST["assigned_to"] ?? "");
$due_date = !empty($_POST["due_date"]) ? $_POST["due_date"] : null;
$status = $_POST["status"] ?? "Pending";

$allowed_statuses = ["Pending", "In Progress", "Completed"];

if (!$project_id || $task_title === "" ||
    !in_array($status, $allowed_statuses, true)) {
    exit("Please enter valid task details.");
}

$stmt = $conn->prepare(
    "INSERT INTO tasks
    (project_id, task_title, description, assigned_to, due_date, status)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "isssss",
    $project_id,
    $task_title,
    $description,
    $assigned_to,
    $due_date,
    $status
);

if ($stmt->execute()) {
    echo "<h2>Task saved successfully!</h2>";
    echo '<a href="add_task.php">Add Another Task</a><br>';
    echo '<a href="view_tasks.php">View All Tasks</a>';
} else {
    echo "Error: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>