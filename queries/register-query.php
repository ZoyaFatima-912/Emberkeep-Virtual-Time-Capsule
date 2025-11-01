<?php
include '../pages/connection.php';
session_start();

if (isset($_POST['signup-btn'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, strtolower($_POST['email']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $raw_password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));

    $_SESSION['signup_name'] = $name;
    $_SESSION['signup_email'] = $email;
    $_SESSION['signup_username'] = $username;
    $_SESSION['signup_contact'] = $contact;

    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $passwordPattern = "/^[A-Za-z0-9!@#$%^&*_-]{8,}$/";
    $contactPattern = "/^\+?[0-9]{1,4}([-\s]?[0-9]{2,5}){2,5}$/";

    $check_username = "SELECT * FROM `user_info` WHERE `username` = '$username'";
    $user_result = mysqli_query($conn, $check_username);
    $check_email = "SELECT * FROM `user_info` WHERE `email` = '$email'";
    $email_result = mysqli_query($conn, $check_email);

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['error'] = 'Invalid email format.';
        header("Location: ../pages/signup.php");
        exit();

    }

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['error'] = 'An account with this email already exists. Please use a different email.';
        header("Location: ../pages/signup.php");
        exit();
    }

    if (mysqli_num_rows($user_result) > 0) {
        $_SESSION['error'] = 'Username already exists. Please choose a different username.';
        header("Location: ../pages/signup.php");
        exit();
    } else if (strlen($username) < 3 || strlen($username) >= 20) {
        $_SESSION['error'] = 'Username must be more than 3 and less than or equal to 20 characters long.';
        header("Location: ../pages/signup.php");
        exit();
    }

    if (!preg_match($passwordPattern, $raw_password)) {
        $_SESSION['error'] = 'Password must be at least 8 characters long and can include letters, numbers, and special characters.';
        header("Location: ../pages/signup.php");
        exit();

    }

    $password = password_hash($raw_password, PASSWORD_DEFAULT);

    if (!preg_match($contactPattern, $contact)) {
        $_SESSION['error'] = 'Invalid contact number format.';
        header("Location: ../pages/signup.php");
        exit();
    }

    $insert_query = "INSERT INTO `user_info`(`name`, `email`, `username`, `password`, `contact_no`) VALUES ('$name','$email','$username','$password','$contact')";

    $result = mysqli_query($conn, $insert_query);

    if ($result) {
        $_SESSION['forgot_message'] = 'Account created successfully! Login to continue.';
        header("Location: ../pages/login.php");
        exit();
    } else {
        $_SESSION['error'] = 'Something went wrong during registration.';
        header("Location: signup.php");
        exit();
    }

}
;

if (isset($_POST['login-btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM `user_info` WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    $_SESSION['login_name'] = $username;

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {

            $_SESSION['username'] = $row['username'];
            header("Location: ../pages/index.php");
            exit();


        } else {
            $_SESSION['error'] = 'Invalid credentials! Please try again.';
            header("Location: ../pages/login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = 'Account not found! Please sign up.';
        header("Location: ../pages/login.php");
        exit();
    }
}
;

if (isset($_POST['logout-btn'])) {
    unset($_SESSION['username']);
    header('location: ../pages/index.php');
}
;

if (isset($_POST['account-save-btn'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $username_previous = mysqli_real_escape_string($conn, $_SESSION['username']);
    $new_password = mysqli_real_escape_string($conn, $_POST['password']);
    $c_password = mysqli_real_escape_string($conn, $_POST['c_password']);

    if (empty($_POST['location'])) {
        $location = 'Location';
    } else {
        $location = mysqli_real_escape_string($conn, $_POST['location']);
    }

    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $contactPattern = "/^\+?[0-9]{1,4}([-\s]?[0-9]{2,5}){2,5}$/";
    $passwordPattern = "/^[A-Za-z0-9!@#$%^&*_-]{8,}$/";

    $get_user_query = "SELECT id FROM user_info WHERE username = '$username_previous'";
    $get_user_result = mysqli_query($conn, $get_user_query);
    $current_user = mysqli_fetch_assoc($get_user_result);
    $current_user_id = $current_user['id'];

    $check_username = "SELECT * FROM `user_info` WHERE `username` = '$username' AND id != '$current_user_id'";
    $user_result = mysqli_query($conn, $check_username);
    $check_email = "SELECT * FROM `user_info` WHERE `email` = '$email' AND id != '$current_user_id'";
    $email_result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($user_result) > 0) {
        $_SESSION['error-edit'] = 'Username already exists. Please choose a different username.';
        header("Location: ../pages/edit-page.php");
        exit();
    } else if (strlen($username) < 3 || strlen($username) >= 20) {
        $_SESSION['error-edit'] = 'Username must be more than 3 and less than or equal to 20 characters long.';
        header("Location: ../pages/edit-page.php");
        exit();
    }

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['error-edit'] = 'Invalid email format.';
        header("Location: ../pages/edit-page.php");
        exit();

    }

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['error-edit'] = 'An account with that email already exists. Please use a different email.';
        header("Location: ../pages/edit-page.php");
        exit();
    }


    if (!preg_match($contactPattern, $contact)) {
        $_SESSION['error-edit'] = 'Invalid contact number format.';
        header("Location: ../pages/edit-page.php");
        exit();
    }

    $password_update_sql = ""; // keeps it empty if no new password is provided

    if (!empty($new_password)) {
        if (!preg_match($passwordPattern, $new_password)) {
            $_SESSION['error-edit'] = 'Password must be at least 8 characters long and can include letters, numbers, and special characters.';
            header("Location: ../pages/edit-page.php");
            exit();
        }

        if ($new_password !== $c_password) {
            $_SESSION['error-edit'] = 'New password and confirm password do not match.';
            header("Location: ../pages/edit-page.php");
            exit();
        }

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $password_update_sql = ", `password` = '$hashed_password'";
    }

    if (empty($_FILES['profile_image']['name'])) {

        $query = "UPDATE user_info  SET `name` = '$name', `username` = '$username', `email` = '$email', `contact_no` = '$contact', `location` = '$location' $password_update_sql WHERE `username` = '$username_previous'";

        $result = mysqli_query($conn, $query);

        if ($result) {
            $_SESSION['username'] = $username;
            header('location: ../pages/account.php');
        } else {
            $_SESSION['error-edit'] = 'There was an error updating your profile.';
            header("Location: ../pages/edit-page.php");
            exit();
        }


    } else {
        $image = mysqli_real_escape_string($conn, $_FILES['profile_image']['name']);
        $tmp_dir = $_FILES['profile_image']['tmp_name'];
        $target = '../Assets/profile-pics/' . basename($image);

        $query = "UPDATE user_info  SET `name` = '$name', `username` = '$username', `email` = '$email', `contact_no` = '$contact', `location` = '$location', `profile_pic` = '$image' $password_update_sql WHERE `username` = '$username_previous'";

        $result = mysqli_query($conn, $query);

        if ($result) {
            $_SESSION['username'] = $username;
            move_uploaded_file($tmp_dir, $target);
            header('location: ../pages/account.php');
        } else {
            $_SESSION['error-edit'] = 'There was an error updating your profile.';
            header("Location: ../pages/edit-page.php");
            exit();
        }
    }

    $query_capsule = "UPDATE `capsules` SET `username`='$username' WHERE `username` = '$username_previous'";
    mysqli_query($conn, $query_capsule);
    $_SESSION['edit-success'] = 'Profile updated successfully!';

}
;

// if (isset($_POST['account-font-btn'])) {
//     $font = $_POST['font'];
//     $username = $_SESSION['username'];
//     $query = "UPDATE user_info SET capsule_font = '$font' WHERE username = '$username'";
//     mysqli_query($conn, $query);

//     $_SESSION['edit-success'] = "Your capsules' font is updated!"; 
//     header("Location: ../pages/account.php");
//     exit();
// }
// ;

?>