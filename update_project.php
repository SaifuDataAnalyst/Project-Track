<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$project_name = trim($_POST["project_name"] ?? "");
$description = trim($_POST["description"] ?? "");
$start_date = $_POST["start_date"] ?: null;
$deadline = $_POST["deadline"] ?: null;
$status = $_POST["status"] ?? "Pending";

$allowed_statuses = ["Pending", "In Progress", "Completed"];

if (!$id || $project_name === "" ||
    !in_array($status, $allowed_statuses, true)) {
    exit("Please enter valid project details.");
}

$stmt = $conn->prepare(
    "UPDATE projects
     SET project_name = ?, description = ?,
         start_date = ?, deadline = ?, status = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "sssssi",
    $project_name,
    $description,
    $start_date,
    $deadline,
    $status,
    $id
);

if ($stmt->execute()) {
    header("Location: view_projects.php");
    exit;
} else {
    echo "Update failed: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>