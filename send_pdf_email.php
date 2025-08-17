<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'library/fpdf.php';
require 'library/PHPMailer/src/PHPMailer.php';
require 'library/PHPMailer/src/SMTP.php';
require 'library/PHPMailer/src/Exception.php';

// Generate PDF using FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'This is a sample PDF attachment', 0, 1);
$pdf->Output('F', 'pdf/letter.pdf'); // Save to file

// Send Email using PHPMailer
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'your_email@gmail.com'; // Your Gmail
    $mail->Password   = 'your_app_password';    // Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('your_email@gmail.com', 'Ibnu Darul Salaam');
    $mail->addAddress('user_email@gmail.com'); // Change this dynamically
    $mail->addAttachment('pdf/letter.pdf', 'Letter.pdf');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Your Approval Letter';
    $mail->Body    = 'Assalamualaikum, please find your letter attached.';

    $mail->send();
    echo 'Email sent successfully.';
} catch (Exception $e) {
    echo "Email failed. Error: {$mail->ErrorInfo}";
}
