<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendEmailToApplicant($toEmail, $toName, $subject, $message) {

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // Gmail account
        $mail->Username   = 'russelserafin1129@gmail.com';
        $mail->Password   = 'hmwmqvvplkrdsigd';  // App password here

        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender
        $mail->setFrom('russelserafin1129@gmail.com', 'Yumisaira Admin');
        
        // Recipient
        $mail->addAddress($toEmail, $toName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = nl2br($message);

        $mail->send();
        return true;

    } catch (Exception $e) {
        return "Message could not be sent. Error: {$mail->ErrorInfo}";
    }
}
