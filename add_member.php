<?php
require_once "auth.php";
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Team Member - Project Track</title>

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

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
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
    <h2>Add Team Member</h2>

    <form action="save_member.php" method="POST">

        <label>Member Name</label>
        <input type="text" name="member_name" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Role</label>
        <input type="text" name="role" placeholder="e.g. Developer">

        <label>Phone</label>
        <input type="text" name="phone">

        <button type="submit">Save Member</button>

    </form>
</div>

</body>
</html>