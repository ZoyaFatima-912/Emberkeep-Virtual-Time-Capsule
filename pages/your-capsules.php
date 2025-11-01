<?php
$title = "Your Capsules | Emberkeep";
include './header.php';
include './connection.php';

if (!isset($_SESSION['username'])) { 
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];

$query = "SELECT `id`, `capsule-title`, `message`, `unlock-date`, `unlock-time` FROM `capsules` WHERE `username` = '$username' order by `id` DESC";
$query2 = "SELECT `profile_pic` FROM `user_info` WHERE `username` = '$username'";

$capsule_data = mysqli_query($conn, $query);
$profile_data = mysqli_query($conn, $query2);

$profile_pic = mysqli_fetch_assoc($profile_data);

function decryptMessage($encryptedMessage, $key)
{
    $data = base64_decode($encryptedMessage);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
}


?>

<main> 

<div class="container your-capsules mb-5">

    <div class="main-wrapper d-flex align-items-center position-relative mt-5 mb-4" style="height: 80px;">
        <!-- Centered Heading -->
        <h1 class="capsule m-0 position-absolute start-50 translate-middle-x" style="color:black;">
            Your Capsules
        </h1>

        <!-- Search bar aligned to right -->
        <div class="search-wrapper ms-auto">
            <div class="search-input-container">
                <input type="text" id="search-box" placeholder="Search capsules..." autocomplete="off" />
                <span class="search-icon"><i class="fas fa-search"></i></span>
            </div>
        </div>
    </div>

    <?php
    if (isset($_SESSION['your-capsule-page-error'])) {
        ?>
        <div class="read-cap-messages ms-4">
            <?php
            echo $_SESSION['your-capsule-page-error'];
            unset($_SESSION['your-capsule-page-error']);
            ?>
        </div>
        <?php
    }

    if (isset($_SESSION['your-capsule-page-message'])) {
        ?>
        <div class="read-cap-messages success-message ms-4">
            <?php
            echo $_SESSION['your-capsule-page-message'];
            unset($_SESSION['your-capsule-page-message']);
            ?>
        </div>
        <?php
    }
    ?>

    <div class="your-capsules-cards">

        <div class="container">
            <div class="row" id="olddata">

                <?php
                if (mysqli_num_rows($capsule_data) > 0) {
                    while ($row = mysqli_fetch_assoc($capsule_data)) {
                        $title = $row['capsule-title'];
                        $udate = $row['unlock-date'];
                        $utime = $row['unlock-time'];
                        $id = $row['id'];
                        $unlock_datetime = $udate . ' ' . $utime;

                        $message = decryptMessage($row['message'], 'emberkeep-zzh-#@!87654321qwertyu');
                        $preview_limit = 30;
                        $short_message = substr($message, 0, $preview_limit);
                        $title_preview = 15;
                        $short_title = substr($title, 0, $title_preview);
                        ?>

                        <div class="col-lg-4 col-md-6 col-sm-12 mb-4 d-flex justify-content-center  capsule-column">

                            <div class="capsule-card-container mt-4" data-unlock="<?php echo $unlock_datetime; ?>"
                                data-title="<?php echo strtolower($title); ?>" data-id="<?php echo $row['id']; ?>"
                                data-message="<?php echo strtolower($message); ?>">
                                <div class="inner-card-container">
                                    <div class="mb-2 d-flex "><img
                                            src="../Assets/profile-pics/<?php echo $profile_pic['profile_pic']; ?>" alt=""
                                            class="me-1"><small><?php echo $username ?></small></div>
                                    <div>
                                        <h2><?php echo strlen($title) > $title_preview ? $short_title . '...' : $short_title; ?>
                                        </h2>
                                    </div>
                                    <div class="message-card mb-2">
                                        <?php echo strlen($message) > $preview_limit ? $short_message . '...' : $short_message; ?>
                                    </div>
                                    <button class="open-capsule-btn">Open</button>
                                </div>

                                <div class="text-center fw-bold text-white pb-1">
                                    <div class="countdown"></div>
                                </div>

                            </div>

                        </div>

                        <?php
                    }
                } else {
                    ?>

                    <div class="empty-capsule-message text-center">
                        Your capsules Will appear here!
                    </div>

                    <?php
                }
                ?>


            </div>
            <div class="row" id="searchresult">

            </div>
        </div>

    </div>

</div>

<div class="password-capsule-wrapper hidden-password-field password-prompt">
    <div id="password-capsule" class="mx-auto">
        <div class="close-password-field text-end ms-3"><i class="fa-solid fa-xmark close-fields"></i></div>
        <form action="../queries/capsule-query.php" method="post" class="p-2">
            <Label class="mb-3">Enter the password to open this capsule:</Label><br>
            <input type="hidden" name="capsule_id" id="capsule_id">
            <input class="mb-3 your-password" type="password" id="password" name="password" required style="padding-right: 35px;">
            <i class="fa-solid fa-eye" id="eye-pass" style="cursor:pointer;transform: translatex(-170%);"></i>
            <br>
            <button type="submit" name="password-btn">Continue</button>
        </form>
    </div> 
</div>

<div class="password-capsule-wrapper hidden-password-field alternate-prompt">
    <div id="alternate-capsule" class="mx-3">
        <div class="close-password-field text-end ms-3"><i class="fa-solid fa-xmark close-fields"></i></div>
        <div class="text-alternate p-3">
            You can't open this capsule right now,<br> wait till the timer goes off!
        </div>
    </div>
</div>

</main>

<!-- jquery cdn -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<script>
    $(document).ready(function () {

        $("#search-box").keyup(function () {

            var data = $(this).val();

            if (data != "") {


                $.ajax({
                    url: "../queries/search-query.php",
                    method: "POST",
                    data: { searchData: data },

                    success: function (capsules) {
                        $("#searchresult").html(capsules).show();
                        $("#olddata").hide();
                        capsuleTimer();
                        opening_modals();

                    }

                })


            } else {
                $('#searchresult').hide();
                $("#olddata").show();
            }



        })



    });
</script>

<script>
    window.addEventListener('pageshow', function (event) {
        if (event.persisted || window.performance && performance.getEntriesByType("navigation")[0].type === "back_forward") {
            // Clear password field when returning via back/forward button and hide password field
            document.getElementById('password').value = '';
            document.querySelector('.password-capsule-wrapper')?.classList.add('hidden-password-field');
        }
    });
</script>

<?php

include 'footer.php';

?>