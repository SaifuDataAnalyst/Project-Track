<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$task_title = trim($_POST["task_title"] ?? "");
$description = trim($_POST["description"] ?? "");
$assigned_to = trim($_POST["assigned_to"] ?? "");
$due_date = !empty($_POST["due_date"]) ? $_POST["due_date"] : null;
$status = $_POST["status"] ?? "Pending";

$allowed_statuses = ["Pending", "In Progress", "Completed"];

if (!$id || $task_title === "" ||
    !in_array($status, $allowed_statuses, true)) {
    exit("Please enter valid task details.");
}

$stmt = $conn->prepare(
    "UPDATE tasks
     SET task_title = ?, description = ?,
         assigned_to = ?, due_date = ?, status = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "sssssi",
    $task_title,
    $description,
    $assigned_to,
    $due_date,
    $status,
    $id
);

if ($stmt->execute()) {
    header("Location: view_tasks.php");
    exit;
} else {
    echo "Update failed: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>