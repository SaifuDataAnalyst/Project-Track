<?php
require_once "auth.php";
require_once "db.php";

$user_id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $old_password = $_POST["old_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($old_password, $user["password"])) {
        $message = "Current password is incorrect.";
    } elseif (strlen($new_password) < 8) {
        $message = "New password must be at least 8 characters.";
    } elseif ($new_password !== $confirm_password) {
        $message = "New passwords do not match.";
    } else {

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $conn->prepare(
            "UPDATE users SET password = ? WHERE id = ?"
        );

        $update->bind_param("si", $hashed_password, $user_id);

        if ($update->execute()) {
            $message = "Password changed successfully!";
        } else {
            $message = "Password update failed.";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Project Track</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 30px;
        }

        .container {
            max-width: 450px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #202b46;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 18px;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button, .back-btn {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 18px;
            background: #3156a3;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .message {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Change Password</h1>

    <form method="POST" action="change_password.php">

        <label>Current Password</label>
        <input type="password" name="old_password" required>

        <label>New Password</label>
        <input type="password" name="new_password"
               minlength="8" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password"
               minlength="8" required>

        <button type="submit">Change Password</button>

    </form>

    <p class="message">
        <?= htmlspecialchars($message) ?>
    </p>

    <a href="index.php" class="back-btn">Back to Dashboard</a>

</div>

</body>
</html>

<?php $conn->close(); ?>