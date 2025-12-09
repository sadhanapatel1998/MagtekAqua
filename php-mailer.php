<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$nameErr = $emailErr = $phoneErr = $subjectErr = $messageErr = '';
$name = $email = $phone = $subject = $message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    $hasError = false;

    // Name validation
    if (empty($name)) {
        $nameErr = "Name is required";
        $hasError = true;
    } elseif (strlen($name) > 30) {
        $nameErr = "Name must not exceed 30 characters";
        $hasError = true;
    } elseif (!preg_match("/^[a-zA-Z\s.,!?'-]*$/", $name)) {
        $nameErr = "Only letters and spaces allowed";
        $hasError = true;
    }

    // Email validation
    if (empty($email)) {
        $emailErr = "Email is required";
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        $hasError = true;
    }

    // Phone validation
    if (empty($phone)) {
        $phoneErr = "Phone number is required";
        $hasError = true;
    } elseif (!preg_match("/^\+?[0-9]{10,15}$/", $phone)) {
        $phoneErr = "Enter a valid phone number";
        $hasError = true;
    }

    // Subject validation
    if (empty($subject)) {
        $subjectErr = "Subject is required";
        $hasError = true;
    } elseif (strlen($subject) > 50) {
        $subjectErr = "Subject must not exceed 50 characters";
        $hasError = true;
    }

    // Message validation
    if (empty($message)) {
        $messageErr = "Message is required";
        $hasError = true;
    } elseif (strlen($message) > 500) {
        $messageErr = "Message must not exceed 500 characters";
        $hasError = true;
    }

    // If no errors, send mail
    if (!$hasError) {

        $mail = new PHPMailer(true);

        try {
            // SMTP Settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'shivampal.hovermedia@gmail.com';
            $mail->Password   = 'fhltoiupggjbnzeg'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Allow self-signed SSL
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];

            // Recipients
            $mail->setFrom('shivampal.hovermedia@gmail.com', 'Magtek Aqua');
            $mail->addAddress('magtekaqua@gmail.com', 'Enquiry');

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = "New Enquiry: $subject";
            $mail->Body = "
                <h3>New Enquiry Submitted</h3>
                <table border='1' cellpadding='6' cellspacing='0'>
                    <tr><td><b>Name</b></td><td>{$name}</td></tr>
                    <tr><td><b>Email</b></td><td>{$email}</td></tr>
                    <tr><td><b>Phone</b></td><td>{$phone}</td></tr>
                    <tr><td><b>Subject</b></td><td>{$subject}</td></tr>
                    <tr><td><b>Message</b></td><td>{$message}</td></tr>
                </table>
            ";

            $mail->send();
            header("Location:thankyou.php");
            exit();

        } catch (Exception $e) {
            header("Location: error.php?error=1");
            exit();
        }
    }
}
?>
