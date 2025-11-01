<?php
session_start();
include 'connection.php';

if (isset($_SESSION['username'])) {

    $username = $_SESSION['username'];

    $query = "SELECT * FROM `user_info` WHERE `username` = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
    }

}

$current_page = basename($_SERVER['PHP_SELF']);

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Courgette&family=Festive&family=Grand+Hotel&family=Indie+Flower&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Pacifico&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Playwrite+AU+QLD:wght@100..400&family=Redressed&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Sniglet:wght@400;800&family=Sunshiney&family=Winky+Rough:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <!-- favicon -->
    <link rel="shortcut icon" href="../Assets/logo/emberkeep-sorting-hat.png" type="image/x-icon">
    <!-- custom css -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <!-- navbar starts -->
        <nav class="navbar navbar-expand-xl border-bottom border-black capsule-nav">
            <div class="container-fluid">
                <a class="navbar-brand capsule-logo ms-4" href="index.php">Emberkeep</a>
                <button class="navbar-toggler nav-bars-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <!-- <span class="navbar-toggler-icon"></span> -->
                    <i class="fa-solid fa-bars nav-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <a class="nav-link capsule-nav-items <?php if ($current_page == 'index.php') {
                            echo 'active-nav';
                        } ?>" href="index.php">Home</a>
                        <a class="nav-link capsule-nav-items <?php if ($current_page == 'about-us.php') {
                            echo 'active-nav';
                        } ?>" href="about-us.php">About us</a>
                        <a class="nav-link capsule-nav-items <?php if ($current_page == '../ai/chatbot.php') {
                            echo 'active-nav';
                        } ?>" href="../ai/chatbot.php">AI Chatbot</a>
                        <a class="nav-link capsule-nav-items <?php if ($current_page == 'your-capsules.php') {
                            echo 'active-nav';
                        } ?>" href="your-capsules.php">Your capsules</a>
                        <a class="nav-link capsule-nav-items <?php if ($current_page == 'explore-capsules.php') {
                            echo 'active-nav';
                        } ?>" href="explore-capsules.php">Explore capsules</a>
                        <a class="nav-link capsule-nav-items <?php if ($current_page == 'keepers.php') {
                            echo 'active-nav';
                        } ?>" href="keepers.php">Keepers</a>
                        <a class="nav-link capsule-nav-items <?php if ($current_page == 'help.php') {
                            echo 'active-nav';
                        } ?>" href="help.php">Help</a>
                    </div>
                    <div class="navbar-nav ms-auto">
                        <a class="nav-link capsule-nav-items nav-items-r create-btn" href="capsule.php">Create Time
                            Capsule</a>
                        <?php if (isset($_SESSION['username'])) { ?>
                            <a class="nav-link capsule-nav-items nav-items-r user-icon hover-container" href="account.php"
                                style="margin-right:10px"><img
                                    src="../Assets/profile-pics/<?php echo $row['profile_pic']; ?>" alt="Profile-pic"
                                    id="header-profile-img">
                                <div class="hover-text">
                                    <?php echo $username; ?>
                                </div>
                            </a>
                        <?php } else { ?>
                            <a class="nav-link capsule-nav-items nav-items-r login-btn" href="login.php">Log In</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </nav>
        <!-- navbar ends -->
    </header>