<?php
$title = "Your Profile | Emberkeep";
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

    <!-- ACCOUNT-SETTING-SECTION -->

    <div class="account-wrapper">
        <h2 class="account-heading mb-4">Account Settings</h2>

        <div class="read-cap-messages success-message">
            <?php
            if (isset($_SESSION['edit-success'])) {
                echo $_SESSION['edit-success'];
                unset($_SESSION['edit-success']);
            }
            ?>
        </div>
        <div class="account-card account-profile">
            <div class="account-profile-info">
                <img src="../Assets/profile-pics/<?php echo $row['profile_pic']; ?>" alt="Profile Picture"
                    class="account-profile-img" />
                <div>
                    <h3 class="account-profile-name"><?php echo $username; ?></h3>
                    <p class="account-profile-location"><?php echo $row['location']; ?></p>
                </div>
            </div>
            <a href="./edit-page.php" class="account-edit-link-btn"><i class="fas fa-pen"></i> Edit</a>
        </div>

        <!-- ACCOUNT-SETTING-SECTION-ENDED -->

        <!-- ACCOUNT-PERSONAL-INFORMATION-SECTION -->

        <div class="account-card">
            <div class="account-card-header">
                <h3 class="account-card-title">Personal Information</h3>
            </div>

            <div class="account-info-grid">
                <div class="account-info-block">
                    <label class="account-info-label">Full Name</label>
                    <p class="account-info-value"><?php echo $row['name']; ?></p>
                </div>
                <div class="account-info-block">
                    <label class="account-info-label">Email Address</label>
                    <p class="account-info-value"><?php echo $row['email']; ?></p>
                </div>
                <div class="account-info-block">
                    <label class="account-info-label">Phone</label>
                    <p class="account-info-value"><?php echo $row['contact_no']; ?></p>
                </div>
            </div>
        </div>

        <!-- <div class="account-card">
            <div class="account-card-header">
                <h3 class="account-card-title">Appearance</h3>
            </div>
            <form action="../queries/register-query.php" method="post" class="appearance-form">
                <label class="account-info-label">Capsule's Font</label>
                <div class="row align-items-center g-3">
                    <div class="col-auto">
                        <select name="font" class="form-select appearance-select">
                            <?php $selectedFont = $row['capsule_font'] ?? 'arial'; ?>
                            <option value="arial" <?php if ($selectedFont == 'arial')
                                echo 'selected'; ?>>Arial</option>
                            <option value="new-roman" <?php if ($selectedFont == 'new-roman')
                                echo 'selected'; ?>>Times
                                New Roman</option>
                            <option value="Pacifico" <?php if ($selectedFont == 'Pacifico')
                                echo 'selected'; ?>>Pacifico
                            </option>
                            <option value="opensans" <?php if ($selectedFont == 'opensans')
                                echo 'selected'; ?>>Open Sans
                            </option>
                            <option value="winky" <?php if ($selectedFont == 'winky')
                                echo 'selected'; ?>>Winky Rough
                            </option>
                            <option value="roboto-c" <?php if ($selectedFont == 'roboto-c')
                                echo 'selected'; ?>>Roboto Condensed
                            </option>
                            <option value="roboto-m" <?php if ($selectedFont == 'roboto-m')
                                echo 'selected'; ?>>Roboto Mono
                            </option>
                            <option value="playfair-d" <?php if ($selectedFont == 'playfair-d')
                                echo 'selected'; ?>>Playfair Display
                            </option>
                            <option value="playwrite" <?php if ($selectedFont == 'playwrite')
                                echo 'selected'; ?>>Playwrite AU QLD
                            </option>
                            <option value="courgette" <?php if ($selectedFont == 'courgette')
                                echo 'selected'; ?>>Courgette
                            </option>
                            <option value="indie-flower" <?php if ($selectedFont == 'indie-flower')
                                echo 'selected'; ?>>Indie Flower
                            </option>
                            <option value="sunshiney" <?php if ($selectedFont == 'sunshiney')
                                echo 'selected'; ?>>Sunshiney
                            </option>
                            <option value="bricolage-g" <?php if ($selectedFont == 'bricolage-g')
                                echo 'selected'; ?>>Bricolage Grotesque
                            </option>
                            <option value="grand-hotel" <?php if ($selectedFont == 'grand-hotel')
                                echo 'selected'; ?>>Grand Hotel
                            </option>
                            <option value="sniglet" <?php if ($selectedFont == 'sniglet')
                                echo 'selected'; ?>>Sniglet
                            </option>
                            <option value="redressed" <?php if ($selectedFont == 'redressed')
                                echo 'selected'; ?>>Redressed
                            </option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="account-font-btn" name="account-font-btn">Save</button>
                    </div>
                </div>
            </form>
        </div> -->

        <form action="../queries/register-query.php" method="post">
            <button class="account-logout px-3 py-1" name="logout-btn">
                Log-out
            </button>
        </form>
    </div>


    <!-- ACCOUNT-PERSONAL-INFORMATION-SECTION-ENDED -->
</main>
<?php
include 'footer.php';
?>