<?php
require 'config.php';
require 'generate_pdf.php';
require 'send_mail.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $student_name = $_POST['student_name'];
    $action = $_POST['action']; // approve or reject

    // 1. Update status in database
    $stmt = $conn->prepare("UPDATE student_registration SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $action, $id);
    $stmt->execute();

    // 2. Generate the PDF letter
    $pdf_path = generate_pdf($student_name, $action);

    // 3. Send email with attached PDF
    send_mail_with_pdf($email, $student_name, $action, $pdf_path);

    header("Location: admin-dashboard.php?message=success");
    exit;
}
?>
