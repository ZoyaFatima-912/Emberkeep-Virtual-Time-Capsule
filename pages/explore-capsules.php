<?php
$title = "Public Capsules | Emberkeep";
include './header.php';
include './connection.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];

$query = "SELECT * FROM `capsules` WHERE `type` = 'public' order by `id` DESC";

$capsule_data = mysqli_query($conn, $query);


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
                Explore Capsules
            </h1>

            <!-- Search bar aligned to right -->
            <div class="search-wrapper ms-auto">
                <div class="search-input-container">
                    <input type="text" id="search-box-public" placeholder="Search capsules..." autocomplete="off" />
                    <span class="search-icon"><i class="fas fa-search"></i></span>
                </div>
            </div>
        </div>

        <div class="your-capsules-cards">

            <div class="container">
                <div class="row" id="olddata">

                    <?php
                    if (mysqli_num_rows($capsule_data) > 0) {
                        while ($row = mysqli_fetch_assoc($capsule_data)) {
                            $title = $row['capsule-title'];
                            $udate = $row['unlock-date'];
                            $utime = $row['unlock-time'];
                            $username_c = $row['username'];
                            $id = $row['id'];

                            $unlock_datetime = $udate . ' ' . $utime;

                            $message = decryptMessage($row['message'], 'emberkeep-zzh-#@!87654321qwertyu');
                            $preview_limit = 30;
                            $short_message = substr($message, 0, $preview_limit);
                            $title_preview = 15;
                            $short_title = substr($title, 0, $title_preview);

                            $query2 = "SELECT `profile_pic` FROM `user_info` WHERE `username` = '$username_c'";
                            $profile_data = mysqli_query($conn, $query2);
                            $profile_pic = mysqli_fetch_assoc($profile_data);

                            ?>

                            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 d-flex justify-content-center">

                                <div class="capsule-card-container mt-4" data-unlock="<?php echo $unlock_datetime; ?>"
                                    data-id="<?php echo $row['id']; ?>">
                                    <div class="inner-card-container">
                                        <div class="mb-2 d-flex "><img
                                                src="../Assets/profile-pics/<?php echo $profile_pic['profile_pic']; ?>" alt=""
                                                class="me-1"><small><?php echo $username_c ?></small></div>
                                        <div>
                                            <h2><?php echo strlen($title) > $title_preview ? $short_title . '...' : $short_title; ?>
                                            </h2>
                                        </div>
                                        <div class="message-card mb-2">
                                            <?php echo strlen($message) > $preview_limit ? $short_message . '...' : $short_message; ?>
                                        </div>
                                        <form action="./read-public-capsules.php" method="get" target="_blank">
                                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                            <button class="open-public-capsule-btn">Open</button>
                                            <?php if ($username_c != $username) { ?>
                                                <button class="connect-btn btn " data-capsule-id="<?php echo $row['id']; ?>">
                                                    Connect
                                                </button>
                                            <?php } ?>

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
                        ?>

                        <div class="empty-capsule-message text-center">
                            Public capsules Will appear here!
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
</main>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<script>
    $(document).ready(function () {

        $("#search-box-public").keyup(function () {

            var data = $(this).val();

            if (data != "") {


                $.ajax({
                    url: "../queries/search-query.php",
                    method: "POST",
                    data: { search_public_data: data },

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
<script src="../js/explore-connect.js"></script>


<?php

include 'footer.php';

?>