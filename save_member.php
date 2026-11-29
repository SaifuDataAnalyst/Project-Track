<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$member_name = trim($_POST["member_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$role = trim($_POST["role"] ?? "");
$phone = trim($_POST["phone"] ?? "");

if ($member_name === "") {
    exit("Member name is required.");
}

$stmt = $conn->prepare(
    "INSERT INTO team_members
    (member_name, email, role, phone)
    VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $member_name,
    $email,
    $role,
    $phone
);

if ($stmt->execute()) {
    echo "<h2>Team Member saved successfully!</h2>";
    echo '<a href="add_member.php">Add Another Member</a><br>';
    echo '<a href="view_members.php">View All Members</a>';
} else {
    echo "Error: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>