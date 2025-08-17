<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'library/PHPMailer/src/Exception.php';
require 'library/PHPMailer/src/PHPMailer.php';
require 'library/PHPMailer/src/SMTP.php';

function send_mail_with_pdf($to, $name, $status, $pdf_path) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'youremail@gmail.com'; // Change this
        $mail->Password = 'yourpassword';        // Use Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('youremail@gmail.com', 'Admin Kelas');
        $mail->addAddress($to, $name);

        // Attach PDF
        $mail->addAttachment($pdf_path);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Status Pendaftaran Kelas Mengaji';
        $mail->Body    = "Assalamu’alaikum $name,<br><br>Sila semak surat yang dilampirkan.<br><br>Terima kasih.";

        $mail->send();
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
    }
}
?>
