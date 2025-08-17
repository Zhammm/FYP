<?php
session_start();
include '../includes/db.php';

$user_id = $_SESSION['user_id'];
$class = $_POST['class'];

$sql = "INSERT INTO registrations (user_id, class_name, status) VALUES (?, ?, 'pending')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $class);
$stmt->execute();
$stmt->close();

header("Location: class-registration.php");
exit();
