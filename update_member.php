<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$member_name = trim($_POST["member_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$role = trim($_POST["role"] ?? "");
$phone = trim($_POST["phone"] ?? "");

if (!$id || $member_name === "") {
    exit("Please enter valid member details.");
}

$stmt = $conn->prepare(
    "UPDATE team_members
     SET member_name = ?, email = ?, role = ?, phone = ?
     WHERE id = ?"
);

if (!$stmt) {
    exit("Database error: " . htmlspecialchars($conn->error));
}

$stmt->bind_param(
    "ssssi",
    $member_name,
    $email,
    $role,
    $phone,
    $id
);

if ($stmt->execute()) {
    echo "<h2>Member updated successfully!</h2>";
    echo "<p><a href='/Project/view_members.php'>Go to All Team Members</a></p>";
} else {
    echo "Update failed: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>