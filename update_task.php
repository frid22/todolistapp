<?php
include 'database.php';
file_put_contents('debug.txt', "ID: $id, Task: $task, Due_date: $due_date, Priority: $priority\n", FILE_APPEND);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $task = $_POST['task'];
    $due_date = $_POST['due_date'];
    $priority = $_POST['priority'];

    $stmt = $conn->prepare("UPDATE tasks SET task=?, due_date=?, priority=? WHERE id=?");
    $stmt->bind_param("sssi", $task, $due_date, $priority, $id);
    $stmt->execute();
    $stmt->close();
}


?>

