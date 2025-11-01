<?php
session_start();
include '../pages/connection.php';
$username = $_SESSION['username'];
 
function decryptMessage($encryptedMessage, $key)
{
    $data = base64_decode($encryptedMessage);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
}

if (isset($_POST['searchData'])) {
    $s = $_POST['searchData'];

    $query = "SELECT * FROM `capsules` WHERE `username` = '$username' AND `capsule-title` LIKE '%$s%'";
    $query2 = "SELECT `profile_pic` FROM `user_info` WHERE `username` = '$username'";

    $result = mysqli_query($conn, $query);
    $profile_data = mysqli_query($conn, $query2);

    $profile_pic = mysqli_fetch_assoc($profile_data);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $title = $row['capsule-title'];
            $udate = $row['unlock-date'];
            $utime = $row['unlock-time'];
            $id = $row['id'];
            $unlock_datetime = $udate . ' ' . $utime;

            $message = decryptMessage($row['message'], 'emberkeep-zzh-#@!87654321qwertyu');
            $preview_limit = 30;
            $short_message = substr($message, 0, $preview_limit);
            $title_preview = 20;
            $short_title = substr($title, 0, $title_preview);
            ?>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-5 d-flex justify-content-center  capsule-column">

                <div class="capsule-card-container mt-4" data-unlock="<?php echo $unlock_datetime; ?>"
                    data-title="<?php echo strtolower($title); ?>" data-id="<?php echo $row['id']; ?>"
                    data-message="<?php echo strtolower($message); ?>">
                    <div class="inner-card-container">
                        <div class="mb-2 d-flex "><img src="../Assets/profile-pics/<?php echo $profile_pic['profile_pic']; ?>"
                                alt="" class="me-1"><small><?php echo $username ?></small></div>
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
        echo "<div class=\"empty-capsule-message text-center\">
                        No capsules found!
                    </div>";
    }


    ?>

    <div class="password-capsule-wrapper hidden-password-field password-prompt">
        <div id="password-capsule" class="close-on-touch">
            <div class="close-password-field text-end ms-3"><i class="fa-solid fa-xmark"></i></div>
            <form action="../queries/capsule-query.php" method="post" class="p-2">
                <Label class="mb-3">Enter the password to open this capsule:</Label><br>
                <input type="hidden" name="capsule_id" id="capsule_id">
                <input class="mb-3" type="password" id="password" name="password" required>
                <i class="fa-solid fa-eye" id="eye-pass" style="cursor:pointer;transform: translatex(-170%);"></i>
                <br>
                <button type="submit" name="password-btn">Continue</button>
            </form>
        </div>
    </div>

    <div class="password-capsule-wrapper hidden-password-field alternate-prompt">
        <div id="alternate-capsule" class="close-on-touch">
            <div class="close-password-field text-end ms-3"><i class="fa-solid fa-xmark"></i></div>
            <div class="text-alternate p-3">
                You can't open this capsule right now,<br> wait till the timer goes off!
            </div>
        </div>
    </div>

    <?php
}
;

if (isset($_POST['search_public_data'])) {
    // echo "<script>console.log('ajax working');</script>";
    $s = $_POST['search_public_data'];

    $query = "SELECT * FROM `capsules` WHERE `type` = 'public' AND (`capsule-title` LIKE '%$s%' OR `username` LIKE '%$s%')";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result)) {

        while ($row = mysqli_fetch_assoc($result)) {

            $title = $row['capsule-title'];
            $udate = $row['unlock-date'];
            $utime = $row['unlock-time'];
            $username_c = $row['username'];
            $id = $row['id'];

            $unlock_datetime = $udate . ' ' . $utime;

            $message = decryptMessage($row['message'], 'emberkeep-zzh-#@!87654321qwertyu');
            $preview_limit = 30;
            $short_message = substr($message, 0, $preview_limit);
            $title_preview = 20;
            $short_title = substr($title, 0, $title_preview);

            $query2 = "SELECT `profile_pic` FROM `user_info` WHERE `username` = '$username_c'";
            $profile_data = mysqli_query($conn, $query2);
            $profile_pic = mysqli_fetch_assoc($profile_data);

            ?>
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 d-flex justify-content-center">

                <div class="capsule-card-container mt-4" data-unlock="<?php echo $unlock_datetime; ?>"
                    data-id="<?php echo $row['id']; ?>">
                    <div class="inner-card-container">
                        <div class="mb-2 d-flex "><img src="../Assets/profile-pics/<?php echo $profile_pic['profile_pic']; ?>"
                                alt="" class="me-1"><small><?php echo $username_c ?></small></div>
                        <div>
                            <h2><?php echo strlen($title) > $title_preview ? $short_title . '...' : $short_title; ?>
                            </h2>
                        </div>
                        <div class="message-card mb-2">
                            <?php echo strlen($message) > $preview_limit ? $short_message . '...' : $short_message; ?>
                        </div>
                        <form action="./read-public-capsules.php" method="post" target="_blank">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <button class="open-public-capsule-btn" name="publicr-btn">Open</button>
                        </form>
                    </div>

                    <div class="text-center fw-bold text-white pb-1">
                        <div class="countdown"></div>
                    </div>

                </div>

            </div>
            <?php
        }

    } else {
        echo "<div class=\"empty-capsule-message text-center\">
                        No capsules or users found!
                    </div>";
    }



}


?>