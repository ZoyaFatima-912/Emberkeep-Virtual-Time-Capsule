<?php

include './connection.php';
session_start();

if (!isset($_SESSION['capsule-id'])) {
    header('Location: your-capsules.php');
    exit();
}
;

$capsule_id = $_SESSION['capsule-id'];

$fontMap = [
    'arial' => 'Arial',
    'new-roman' => 'Times New Roman',
    'Pacifico' => '"Pacifico", cursive',
    'opensans' => 'Open Sans',
    'winky' => 'Winky Rough',
    'roboto-c' => 'Roboto Condensed',
    'roboto-m' => 'Roboto Mono',
    'playfair-d' => 'Playfair Display',
    'playwrite' => 'Playwrite AU QLD',
    'courgette' => 'Courgette',
    'indie-flower' => 'Indie Flower',
    'sunshiney' => 'Sunshiney',
    'bricolage-g' => 'Bricolage Grotesque',
    'grand-hotel' => 'Grand Hotel',
    'sniglet' => 'Sniglet',
    'redressed' => 'Redressed'
];

$query = "SELECT * FROM `capsules` WHERE `id` = '$capsule_id'";
$result = mysqli_query($conn, $query);
$key = 'emberkeep-zzh-#@!87654321qwertyu';
$row = mysqli_fetch_assoc($result);
$dbFont = $row['capsule_font'] ?? 'arial';
$capsuleFont = $fontMap[$dbFont] ?? 'Arial, sans-serif';

function decryptMessage($encryptedMessage, $key)
{
    $data = base64_decode($encryptedMessage);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $row['capsule-title']; ?> | Emberkeep</title>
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
    <!-- custom css -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .capsule-font {
            font-family:
                <?php echo $capsuleFont; ?>
            ;
        }
    </style>
</head>

<body id="reading-capsule-body">

    <div class="back-container ms-4 mt-4">
        <i class="fa-solid fa-arrow-left back-your-cap"></i>
    </div>

    <div class="read-capsule">
        <div class="inner-read-capsule inner-private-capsule">
            <?php
            if (isset($_SESSION['read-page-error'])) {
                ?>
                <div class="read-cap-messages">
                    <?php
                    echo $_SESSION['read-page-error'];
                    unset($_SESSION['read-page-error']);
                    ?>
                </div>
                <?php
            }

            if (isset($_SESSION['read-page-message'])) {
                ?>
                <div class="read-cap-messages success-message">
                    <?php
                    echo $_SESSION['read-page-message'];
                    unset($_SESSION['read-page-message']);
                    ?>
                </div>
                <?php
            }
            ?>
            <h1 class="title-readcap text-center mt-4"><?php echo $row['capsule-title']; ?></h1>
            <p class="message-readcap capsule-font mt-5">
                <?php
                echo decryptMessage($row['message'], $key);

                ?>
            </p>
            <div class="files-section capsule-font mt-4">
                <?php
                $fileQuery = "SELECT * FROM `capsule_files` WHERE `capsule_id` = $capsule_id ORDER BY uploaded_at ASC";
                $fileRes = mysqli_query($conn, $fileQuery);

                if ($fileRes && mysqli_num_rows($fileRes) > 0) {
                    echo '<div class="capsule-files-list">';
                    while ($f = mysqli_fetch_assoc($fileRes)) {
                        $diskName = $f['file_name'];
                        $origName = htmlspecialchars($f['original_name']);
                        $mime = $f['mime_type'];
                        $size = (int) $f['size'];
                        $fileUrl = "../Assets/capsule-files/" . rawurlencode($diskName); // adjust path if needed
                
                        // Image preview
                        if (strpos($mime, 'image/') === 0) {
                            echo "<div class='file-item image-item'>
                        <a href='$fileUrl' target='_blank'>
                          <img src='$fileUrl' alt='$origName' class='capsule-thumb' style='max-width:200px;max-height:160px;object-fit:cover;border-radius:6px;'/>
                        </a>
                        <div class='file-caption capsule-font'>$origName</div>
                      </div>";
                        }
                        // Audio
                        elseif (strpos($mime, 'audio/') === 0) {
                            echo "<div class='file-item audio-item'>
                            <audio controls preload='none' style='width:100%' class='capsule-font'><source src='$fileUrl' type='$mime'>Your browser does not support audio element.</audio>
                            <div class='capsule-font'>$origName</div>
                      </div>";
                        }
                        // Video
                        elseif (strpos($mime, 'video/') === 0) {
                            echo "<div class='file-item capsule-font video-item'>
                            <video controls preload='metadata' style='max-width:100%;height:auto' class='capsule-font'><source src='$fileUrl' type='$mime'>Your browser does not support video element.</video>
                            <div class='capsule-font'>$origName</div>
                      </div>";
                        }
                        // PDF inline / link
                        elseif ($mime === 'application/pdf') {
                            echo "<div class='file-item pdf-item'>
                            <a href='$fileUrl' target='_blank' class='capsule-font'>Open PDF</a>
                            <div class='capsule-font'>$origName</div>
                      </div>";
                        }
                        // other binaries — show download link
                        else {
                            echo "<div class='file-item other-item'>
                            <a href='$fileUrl' class='capsule-font' download>Download</a>
                            <div class='capsule-font'>$origName</div>
                      </div>";
                        }
                    }
                    echo '</div>';
                } else {
                    echo "<div class='no-files capsule-font text-muted'>No files attached.</div>";
                }
                ?>
            </div>

            <?php

            if ($row['type'] == 'private') {
                echo "<button class=\"my-4 me-3\" id=\"public-cap-btn\">Make Your Capsule Public</button>";
            } else {
                echo "<button class=\"my-4 me-3\" id=\"private-cap-btn\">Make Your Capsule Private</button>";
            }

            ?>

            <button class="mb-4" id="delete-cap-btn">Delete Your Capsule</button>
        </div>
    </div>


    <div class="password-capsule-wrapper delete-prompt hidden-password-field">
        <div id="alternate-capsule" class="close-on-touch mx-3" style="max-width: 500px;">
            <div class="close-password-field text-end ms-3"><i class="fa-solid fa-xmark close-fields"></i></div>
            <div class="text-alternate p-3">
                Are you sure you want to delete your capsule?<br>
                This action is irreversible. <br>
                <form action="../queries/capsule-query.php" method="post">
                    <input type="hidden" name="capsule-id" value="<?php echo $capsule_id ?>">
                    <button class="mt-3 delete-prompt-btn" name="delete-cap-btn">Yes</button>
                </form>
            </div>
        </div>
    </div>

    <div class="password-capsule-wrapper public-prompt hidden-password-field">
        <div id="alternate-capsule" class="close-on-touch mx-3" style="max-width:500px;">
            <div class="close-password-field text-end ms-3"><i class="fa-solid fa-xmark close-fields"></i></div>
            <div class="text-alternate p-3">
                Are you sure you want to make your capsule public?<br>
                You can always change it back to private.
                <form action="../queries/capsule-query.php" method="post">
                    <input type="hidden" name="capsule-id" value="<?php echo $capsule_id ?>">
                    <button class="mt-3 delete-prompt-btn" name="public-cap-btn">Yes</button>
                </form>
            </div>
        </div>
    </div>

    <div class="password-capsule-wrapper private-prompt hidden-password-field">
        <div id="alternate-capsule" class="close-on-touch mx-3">
            <div class="close-password-field text-end ms-3"><i class="fa-solid fa-xmark close-fields"></i></div>
            <div class="text-alternate p-3">
                Are you sure you want to make your capsule private?<br>

                <form action="../queries/capsule-query.php" method="post">
                    <input type="hidden" name="capsule-id" value="<?php echo $capsule_id ?>">
                    <button class="mt-3 delete-prompt-btn" name="private-cap-btn">Yes</button>
                </form>
            </div>
        </div>
    </div>

    <script src="../js/script-1.js"></script>
</body>

</html>