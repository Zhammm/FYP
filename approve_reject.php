<?php
session_start();
include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if (!isset($_GET['id'], $_GET['action'])) {
    die("Invalid request");
}

$id = intval($_GET['id']);
$action = $_GET['action'] === 'approved' ? 'approved' : 'rejected';

// Get student details
$stmt = $conn->prepare("SELECT email, student_name FROM student_registration WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

$email = $student['email'];
$name = $student['student_name'];

// Update status
$stmt = $conn->prepare("UPDATE student_registration SET status = ? WHERE id = ?");
$stmt->bind_param("si", $action, $id);
$stmt->execute();
$stmt->close();

// Send email
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your_email@gmail.com'; // replace with yours
    $mail->Password = 'your_app_password';    // use App Password, NOT your Gmail password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your_email@gmail.com', 'Admin - IBNU DARUL SALAAM');
    $mail->addAddress($email, $name);

    if ($action === 'approved') {
        $mail->Subject = "Your Class Registration Has Been Approved";
        $mail->Body = "Dear $name,\n\nYour class registration has been approved.\n\nThank you.";
    } else {
        $mail->Subject = "Your Class Registration Has Been Rejected";
        $mail->Body = "Dear $name,\n\nWe regret to inform you that your registration has been rejected.\nPlease contact admin.\n\nThank you.";
    }

    $mail->send();
} catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
}

// Redirect back
header("Location: admin-dashboard-table.php");
exit;
