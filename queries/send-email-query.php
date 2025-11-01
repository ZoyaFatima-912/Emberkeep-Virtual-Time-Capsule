<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';
require '../phpmailer/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = htmlspecialchars($_POST['message']);
    $userEmail = filter_var($_POST['user_email'], FILTER_VALIDATE_EMAIL);

    if (!$userEmail) {
        header("Location: ../pages/help.php?status=invalid");
        exit();
    }

    $mail = new PHPMailer(true);
    $reply = new PHPMailer(true);

    try {
        // SMTP Settings
        foreach ([$mail, $reply] as $m) {
            $m->isSMTP();
            $m->Host = 'smtp.gmail.com';
            $m->SMTPAuth = true;
            $m->Username = 'emberkeep.capsule@gmail.com';
            $m->Password = 'ftrt vekr vgli oqlw';
            $m->SMTPSecure = 'tls';
            $m->Port = 587;
        }

        // Email to Admin (YOU)
        $mail->setFrom('emberkeep.capsule@gmail.com', 'Emberkeep Capsule');
        $mail->addAddress('emberkeep.capsule@gmail.com');
        $mail->isHTML(false);
        $mail->Subject = 'New Email Received';
        $mail->Body = "User Email: $userEmail\n\nMessage:\n$message";
        $mail->send();

        // Auto-response to USER
        $reply->setFrom('emberkeep.capsule@gmail.com', 'Time Capsule Support');
        $reply->addAddress($userEmail);
        $reply->isHTML(true);
        $reply->Subject = 'We Received Your Email';
        $reply->Body = "
          <p>Hi there,</p>
          <p>Thanks for reaching out Time Capsule! We've received your message:</p>
          <blockquote>$message</blockquote>
          <p>Our support team will get back to you as soon as possible.</p>
          <p><strong>– Time Capsule Support</strong></p>
        ";
        $reply->send();

        if (isset($_POST['index-contact'])) {
            header("Location: ../pages/index.php?status=success");
            exit();
        } else {
            header("Location: ../pages/help.php?status=success");
            exit();
        }

    } catch (Exception $e) {
        header("Location: ../pages/help.php?status=error");
        exit();
    }
} else {
    echo "Access denied.";
}
?>