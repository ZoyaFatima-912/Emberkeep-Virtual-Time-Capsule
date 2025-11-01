<?php

session_start();
include '../pages/connection.php';
require '../phpmailer/Exception.php';
require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['continue-pass-btn'])) {
    $email_raw = trim($_POST['email']);
    $email = mysqli_real_escape_string($conn, $email_raw);

    if (empty($email)) {

        $_SESSION['forgot_error'] = "Email field cannot be empty!";
        header("Location: ../pages/forgot-password.php");
        exit();

    } else {

        $check = "SELECT * FROM user_info WHERE email = '$email'";
        $check_query = mysqli_query($conn, $check);

        if (mysqli_num_rows(($check_query)) === 1) {

            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600);

            $token_esc = mysqli_real_escape_string($conn, $token);
            $expires_esc = mysqli_real_escape_string($conn, $expires);

            $upd = "UPDATE user_info SET reset_token='$token_esc', reset_expires='$expires_esc' WHERE email='$email' LIMIT 1";
            mysqli_query($conn, $upd);

            $reset_link = 'http://localhost/php_folders/Emberkeep/pages/reset-password.php?token=' . urlencode($token);

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = "smtp.gmail.com"; 
                $mail->SMTPAuth = true;
                $mail->Username = "emberkeep.capsule@gmail.com";
                $mail->Password = "ftrt vekr vgli oqlw";
                $mail->SMTPSecure = "tls";
                $mail->Port = 587;
                $mail->setFrom("emberkeep.capsule@gmail.com", "Emberkeep Capsule");
                $mail->addAddress($email_raw);

                $mail->isHTML(true);
                $mail->Subject = "Password Reset Request";
                $mail->Body = "
                    <p>Hello,</p>
                    <p>We received a request to reset your password.</p>
                    <p><a href='$reset_link'>Click here to reset</a></p>
                    <p>This link will expire in 1 hour.</p>
                ";
                $mail->AltBody = "Open this link to reset your password: $reset_link";

                $mail->send();

                $_SESSION['forgot_message'] = "We have sent a reset link on your email!";
                header("Location: ../pages/forgot-password.php");
                exit();

            } catch (Exception $e) {
                $_SESSION['forgot_error'] = "Mailer Error: " . $mail->ErrorInfo;
                header("Location: ../pages/forgot-password.php");
                exit();
            }
            ;

        } else {
            $_SESSION['forgot_error'] = "An account with this email doesn't exist!";
            header("Location: ../pages/forgot-password.php");
            exit();
        }


    }

}
;

if (isset($_POST['reset-btn'])) {
    $raw_password = $_POST['password'];
    $c_password = $_POST['c_password']; 
    $raw_token = $_POST['token'];
    $token = mysqli_real_escape_string($conn, $raw_token);
    $passwordPattern = "/^[A-Za-z0-9!@#$%^&*_-]{8,}$/";

    if (!preg_match($passwordPattern, $raw_password)) {
        $_SESSION['forgot_error'] = 'Password must be at least 8 characters long and can include letters, numbers, and special characters.';
        header("Location: ../pages/reset-password.php?token=" . urlencode($raw_token));
        exit();

    }

    $password = password_hash($raw_password, PASSWORD_DEFAULT);

    if (!empty($token)) {

        $token_check = "SELECT * FROM user_info WHERE reset_token='$token' LIMIT 1";
        $token_query = mysqli_query($conn, $token_check);

        if (mysqli_num_rows($token_query) === 1) {
            $row = mysqli_fetch_assoc($token_query);
            $user_id = $row['id'];
            $_SESSION['login_name'] = $row['username'];
            $expire_time = strtotime($row['reset_expires']);

            if ($expire_time > time()) {

                if ($raw_password === $c_password) {

                    $query = "UPDATE user_info SET password='$password', reset_token=NULL, reset_expires=NULL WHERE id='$user_id' LIMIT 1";
                    $result = mysqli_query($conn, $query);

                    if($result){
                        $_SESSION['forgot_message'] = "Password updated successfully!";
                        header("Location: ../pages/login.php");
                        exit();

                    }else{
                        $_SESSION['forgot_error'] = "Error updating password!";
                        header("Location: ../pages/reset-password.php?token=" . urlencode($raw_token));
                        exit();
                    }

                }else{
                    $_SESSION['forgot_error'] = "Passwords do not match!";
                    header("Location: ../pages/reset-password.php?token=" . urlencode($raw_token));
                    exit();
                }

            } else {
                $_SESSION['forgot_error'] = "This reset link has expired!";
                header("Location: ../pages/forgot-password.php");
                exit();
            }

        } else {
            $_SESSION['forgot_error'] = "Invalid token!";
            header("Location: ../pages/forgot-password.php");
            exit();
        }



    } else {
        $_SESSION['forgot_error'] = "Invalid token!";
        header("Location: ../pages/forgot-password.php");
        exit();
    }
}
;

?>