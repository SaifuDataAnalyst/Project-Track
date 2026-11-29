<?php
require_once "auth.php";
require_once "db.php";

$user_id = $_SESSION["user_id"];
$message = "";

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    exit("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid name and email.";
    } else {

        $update = $conn->prepare(
            "UPDATE users SET name = ?, email = ? WHERE id = ?"
        );

        $update->bind_param("ssi", $name, $email, $user_id);

        if ($update->execute()) {
            $_SESSION["user_name"] = $name;
            $message = "Profile updated successfully!";

            $user["name"] = $name;
            $user["email"] = $email;
        } else {
            $message = "Update failed. This email may already be in use.";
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
    <title>Edit Profile - Project Track</title>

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
            box-shadow: 0 3px 12px #00000010;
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
            color: #198754;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Profile</h1>

    <form method="POST" action="profile.php">

        <label>Name</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($user["name"]) ?>" required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($user["email"]) ?>" required>

        <button type="submit">Update Profile</button>

    </form>

    <p class="message"><?= htmlspecialchars($message) ?></p>

    <a href="index.php" class="back-btn">Back to Dashboard</a>

</div>

</body>
</html>

<?php $conn->close(); ?>