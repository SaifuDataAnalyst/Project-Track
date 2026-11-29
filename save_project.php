<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $project_name = trim($_POST["project_name"]);
    $description = trim($_POST["description"]);
    $start_date = $_POST["start_date"] ?: null;
    $deadline = $_POST["deadline"] ?: null;
    $status = $_POST["status"];

    $stmt = $conn->prepare(
        "INSERT INTO projects
        (project_name, description, start_date, deadline, status)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $project_name,
        $description,
        $start_date,
        $deadline,
        $status
    );

    if ($stmt->execute()) {
        echo "<h2>Project saved successfully!</h2>";
        echo '<a href="add_project.php">Add Another Project</a>';
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}
?>