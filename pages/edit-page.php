<?php
$title = "Edit Profile | Emberkeep";
include 'header.php';
include 'connection.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM `user_info` WHERE `username` = '$username'";
$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);
?>

<main>
    <div class="edit-wrapper">
        <h2 class="account-heading mb-4">Edit Profile</h2>

        <?php

        if (isset($_SESSION['error-edit'])) {
            ?>
            <div class="read-cap-messages mb-3" style="font-size:17px;">
                <?php
                echo $_SESSION['error-edit'];
                unset($_SESSION['error-edit']);
                ?>
            </div>
            <?php
        }

        ?>

        <!-- EDIT-PROFILE -->

        <form class="edit-card edit-border edit-info-grid" action="../queries/register-query.php" method="post"
            enctype="multipart/form-data">
            <div class="edit-info-block">
                <label class="edit-info-label">Full Name</label>
                <input type="text" class="edit-input" name="name" value="<?php echo $row['name']; ?>" required>
            </div>

            <div class="edit-info-block">
                <label class="edit-info-label">Username</label>
                <input type="text" class="edit-input" name="username" value="<?php echo $row['username']; ?>" required>
            </div>

            <div class="edit-info-block">
                <label class="edit-info-label">Email Address</label>
                <input type="email" class="edit-input" name="email" value="<?php echo $row['email']; ?>" required>
            </div>

            <div class="edit-info-block">
                <label class="edit-info-label">Phone</label>
                <input type="text" class="edit-input" name="contact" value="<?php echo $row['contact_no']; ?>" required>
            </div>

            <div class="edit-info-block">
                <label class="edit-info-label">Location (Optional)</label>
                <input type="text" class="edit-input" name="location" value="<?php echo $row['location']; ?>">
            </div> 

            <div class="edit-info-block">
                <label class="edit-info-label">New Profile Image (Optional)</label>
                <input type="file" class="edit-input" name="profile_image">
            </div>

            <div class="edit-info-block">
                <label class="edit-info-label">New Password (Optional)</label>
                <div class="password-wrapper">
                    <input type="password" id="password" class="edit-input" name="password"
                        placeholder="Enter new password">
                    <i class="fa-solid fa-eye" id="eye-pass"></i>
                </div>
            </div>

            <div class="edit-info-block">
                <label class="edit-info-label">Confirm Password (Optional)</label>
                <div class="password-wrapper">
                    <input type="password" id="password2" class="edit-input" name="c_password"
                        placeholder="Confirm new password">
                    <i class="fa-solid fa-eye" id="eye-pass2"></i>
                </div>
            </div>

            <div style="grid-column: span 2; text-align: center;">
                <button type="submit" class="account-save-btn" name="account-save-btn">Save Changes</button>
            </div>
        </form>
    </div>
</main>

<!-- EDIT-PROFILE-ENDED -->

<style>
    .password-wrapper {
        position: relative;
        width: 100%;
    }

    .edit-input {
        width: 100%;
        padding-right : 35px;
        /* extra right padding for the icon */
        box-sizing: border-box;
    }

    .password-wrapper i {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
    }
</style>

<?php
include 'footer.php';
?>