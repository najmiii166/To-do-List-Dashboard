<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        header("Location: index.php?status=" . urlencode("Please enter a title"));
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO tasks (title, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $description);
    if ($stmt->execute()) {
        header("Location: index.php?status=" . urlencode("Task added successfully"));
    } else {
        header("Location: index.php?status=" . urlencode("Database error"));
    }
    exit;
}
header("Location: index.php");
exit;
?>
