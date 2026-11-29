<?php
require_once "auth.php";
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid member ID.");
}

$stmt = $conn->prepare("SELECT * FROM team_members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$member = $result->fetch_assoc();

if (!$member) {
    exit("Team member not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Team Member - Project Track</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #202b46;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            background: #3156a3;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Team Member</h1>

    <form action="update_member.php" method="POST">

        <input type="hidden" name="id"
               value="<?= (int)$member['id'] ?>">

        <label>Member Name</label>
        <input type="text" name="member_name"
               value="<?= htmlspecialchars($member['member_name']) ?>"
               required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($member['email'] ?? '') ?>">

        <label>Role</label>
        <input type="text" name="role"
               value="<?= htmlspecialchars($member['role'] ?? '') ?>">

        <label>Phone</label>
        <input type="text" name="phone"
               value="<?= htmlspecialchars($member['phone'] ?? '') ?>">

        <button type="submit">Update Member</button>

    </form>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>