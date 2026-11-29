<?php
require_once "auth.php";
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid project ID.");
}

$stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: view_projects.php");
    exit;
} else {
    echo "Delete failed: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>