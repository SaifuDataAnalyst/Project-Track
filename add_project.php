<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Project</title>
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
            box-shadow: 0 3px 12px #00000015;
        }

        h2 {
            color: #202b46;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea, select {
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
            padding: 13px 22px;
            margin-top: 22px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Add New Project</h2>

    <form action="save_project.php" method="POST">

        <label>Project Name</label>
        <input type="text" name="project_name" required>

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <label>Start Date</label>
        <input type="date" name="start_date">

        <label>Deadline</label>
        <input type="date" name="deadline">

        <label>Status</label>
        <select name="status">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <button type="submit">Save Project</button>

    </form>
</div>

</body>
</html>