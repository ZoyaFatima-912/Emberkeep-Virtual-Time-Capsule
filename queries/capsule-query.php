<?php
session_start();
include '../pages/connection.php';

function encryptMessage($message, $key)
{
    $iv = random_bytes(16); // generate random IV (initialization vector)
    $encrypted = openssl_encrypt($message, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return base64_encode($iv . $encrypted); // combine IV + encrypted string
}
;

if (isset($_POST['save-capsule-btn'])) {
    $title = $_POST['title'];

    $key = 'emberkeep-zzh-#@!87654321qwertyu';
    $message = encryptMessage($_POST['message'], $key);
    $unlockDate = mysqli_real_escape_string($conn, $_POST['unlockDate']);
    $unlockTime = mysqli_real_escape_string($conn, $_POST['unlockTime']);
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    $font = $_POST['font'];

    $unlockDatetimeInput = $unlockDate . ' ' . $unlockTime;

    // Convert to DateTime object
    date_default_timezone_set('Asia/Karachi');
    $unlockDateTime = DateTime::createFromFormat('Y-m-d H:i', $unlockDatetimeInput);
    $currentDateTime = new DateTime();

    // Check if the provided unlock datetime is in the future
    if ($unlockDateTime <= $currentDateTime) {
        $_SESSION['capsule-error-form'] = "Unlock date and time must be in future!";
        $_SESSION['old_title'] = $_POST['title'];
        $_SESSION['old_message'] = $_POST['message'];
        $_SESSION['old_unlockDate'] = $_POST['unlockDate'];
        $_SESSION['old_unlockTime'] = $_POST['unlockTime'];
        $_SESSION['old_font'] = $_POST['font'];
        header("Location: ../pages/capsule.php");
        exit();
    }

    // file size validation
    $maxFileSize = 100 * 1024 * 1024; // 100 MB
    $allowedMimes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'application/pdf',
        'audio/mpeg',
        'audio/ogg',
        'audio/mpeg',
        'video/mp4',
        'video/webm'
    ];

    // matching each file for validations
    if (isset($_FILES['files']) && !empty($_FILES['files']['name'][0])) {
        $countFiles = count($_FILES['files']['name']);
        for ($i = 0; $i < $countFiles; $i++) {

            if ($_FILES['files']['error'][$i] !== UPLOAD_ERR_OK)
                continue;

            $tmpName = $_FILES['files']['tmp_name'][$i];
            $size = (int) $_FILES['files']['size'][$i];

            // size check
            if ($size > $maxFileSize) {
                $_SESSION['capsule-error-form'] = 'Max file size should be 100 MB per file!';
                $_SESSION['old_title'] = $_POST['title'];
                $_SESSION['old_message'] = $_POST['message'];
                $_SESSION['old_unlockDate'] = $_POST['unlockDate'];
                $_SESSION['old_unlockTime'] = $_POST['unlockTime'];
                $_SESSION['old_font'] = $_POST['font'];
                header('location: ../pages/capsule.php');
                exit();
            }

            // mime check
            $mime = false;
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tmpName);
                finfo_close($finfo);
            } elseif (function_exists('mime_content_type')) {
                $mime = mime_content_type($tmpName);
            } else {
                $mime = $_FILES['files']['type'][$i];
            }

            if (!in_array($mime, $allowedMimes)) {
                $_SESSION['capsule-error-form'] = 'Only jpeg, png, gif, pdf, mpeg, ogg, mp4, mp3, webm formats are supported!';
                $_SESSION['old_title'] = $_POST['title'];
                $_SESSION['old_message'] = $_POST['message'];
                $_SESSION['old_unlockDate'] = $_POST['unlockDate'];
                $_SESSION['old_unlockTime'] = $_POST['unlockTime'];
                $_SESSION['old_font'] = $_POST['font'];
                header('location: ../pages/capsule.php');
                exit();
            }
        }
    }

    // if files are validates insert capsule
    $query = "INSERT INTO `capsules`(`username`, `capsule-title`, `message`,`unlock-date`, `unlock-time`,`capsule_font`) 
              VALUES ('$username','$title','$message','$unlockDate','$unlockTime','$font')";
    $result = mysqli_query($conn, $query);
    $capsule_id = mysqli_insert_id($conn);

    $uploadDir = "../Assets/capsule-files/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // inserting files into capsule_files table
    if (isset($_FILES['files']) && !empty($_FILES['files']['name'][0])) {
        $countFiles = count($_FILES['files']['name']);
        for ($i = 0; $i < $countFiles; $i++) {
            if ($_FILES['files']['error'][$i] !== UPLOAD_ERR_OK)
                continue;

            $tmpName = $_FILES['files']['tmp_name'][$i];
            $origName = mysqli_real_escape_string($conn, basename($_FILES['files']['name'][$i]));
            $size = (int) $_FILES['files']['size'][$i];

            //get mime type again for inserting in query
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmpName);
            finfo_close($finfo);

            // safe and unique file naming
            $ext = pathinfo($origName, PATHINFO_EXTENSION);
            // $base = pathinfo($origName, PATHINFO_FILENAME);
            // $safeBase = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
            $unique = $capsule_id . '_' . time() . '_' . bin2hex(random_bytes(4));
            $newName = $unique . ($ext ? '.' . $ext : '');
            $destination = $uploadDir . $newName;

            if (move_uploaded_file($tmpName, $destination)) {
                $fileQuery = "INSERT INTO `capsule_files` (`capsule_id`, `file_name`, `original_name`, `mime_type`, `size`) 
                              VALUES ($capsule_id, '$newName', '$origName', '$mime', $size)";
                mysqli_query($conn, $fileQuery);
            }
        }
    }

    $_SESSION['your-capsule-page-message'] = 'Capsule created successfully!';
    header("Location: ../pages/your-capsules.php");
    exit();

}
;

if (isset($_POST['password-btn'])) {

    $id = mysqli_real_escape_string($conn, $_POST['capsule_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $user_query = "SELECT `username` FROM `capsules` WHERE `id` = '$id' LIMIT 1";

    $result_username = mysqli_query($conn, $user_query);

    if (mysqli_num_rows($result_username) == 1) {
        $user_row = mysqli_fetch_assoc($result_username);
        $username = $user_row['username'];

        $query = "SELECT `password` FROM `user_info` WHERE `username` = '$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {
                $_SESSION['capsule-id'] = $_POST['capsule_id'];
                header('location: ../pages/read-capsule.php');
                exit();

            } else {
                $_SESSION['your-capsule-page-error'] = 'Wrong password! Try again.';
                header('location: ../pages/your-capsules.php');
                exit();
            }
        }
    }

}
;

if (isset($_POST['delete-cap-btn'])) {
    $id = mysqli_real_escape_string($conn, $_POST['capsule-id']);

    $query = "DELETE FROM capsules WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['your-capsule-page-message'] = 'Time Capsule has been successfully deleted!';
        header('location: ../pages/your-capsules.php');
    } else {
        $_SESSION['read-page-error'] = 'Time Capsule is not deleted! Try again.';
        header('location: ../pages/read-capsule.php');
    }
}
;

if (isset($_POST['public-cap-btn'])) {
    $id = mysqli_real_escape_string($conn, $_POST['capsule-id']);

    $query = "UPDATE capsules SET `type` = 'public' WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['read-page-message'] = "Your Time Capsule is now public and will be visible to everyone!";
        header('location: ../pages/read-capsule.php');
    } else {
        $_SESSION['read-page-error'] = 'There’s been an issue. Please try to publicize your Time Capsule again!';
        header('location: ../pages/read-capsule.php');
    }
}
;

if (isset($_POST['private-cap-btn'])) {
    $id = mysqli_real_escape_string($conn, $_POST['capsule-id']);

    $query = "UPDATE capsules SET `type` = 'private' WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['read-page-message'] = 'Your Time Capsule is now private and will only be visible to you!';
        header('location: ../pages/read-capsule.php');
    } else {
        $_SESSION['read-page-error'] = 'There\'s been an issue. Please try to privatize your Time Capsule again!';
        header('location: ../pages/read-capsule.php');
    }
}
;

?>