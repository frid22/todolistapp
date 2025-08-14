<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task = $_POST['task'];
    $due_date = $_POST['due_date'];
$priority = $_POST['priority'];

$stmt = $conn->prepare("INSERT INTO tasks (task, due_date, priority, status) VALUES (?, ?, ?, 'pending')");
$stmt->bind_param("sss", $task, $due_date, $priority);
$stmt->execute();
$stmt->close();
}
?>t;
?>
