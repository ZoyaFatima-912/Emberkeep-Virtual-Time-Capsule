<?php
$title = "Create Capsule | Emberkeep";
include 'header.php';
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>
<style>
    textarea {
        min-height: 200px;
    }
</style>
<main>

    <div class="container capsule-container mb-5">

        <h1 class="capsule mb-5">Create Your Capsule</h1>
        <form id="capsuleForm" action="../queries/capsule-query.php" method="POST" enctype="multipart/form-data">

            <div class="capsule-error">
                <?php
                if (isset($_SESSION['capsule-error-form'])) {
                    echo $_SESSION['capsule-error-form'];
                    unset($_SESSION['capsule-error-form']);
                }
                ?>
            </div>

            <label for="title">Title</label>
            <input type="text" id="title" name="title" class="capsule-input"
                value="<?php echo isset($_SESSION['old_title']) ? htmlspecialchars($_SESSION['old_title']) : ''; ?>"
                required>

            <label for="message">Message / Memory</label>
            <textarea id="message" name="message" rows="10" class="capsule-input"
                required><?php echo isset($_SESSION['old_message']) ? htmlspecialchars($_SESSION['old_message']) : ''; ?></textarea>

            <label for="file">Upload Files (optional)</label>
            <input type="file" id="file" name="files[]" class="capsule-input" multiple>

            <label for="font">Capsule's Font</label>
            <select name="font" class="form-select capsule-input" required>
                <?php $selectedFont = $_SESSION['old_font'] ?? 'arial'; ?>
                <option value="arial" style="font-family: 'Arial';" <?php if ($selectedFont == 'arial')
                    echo 'selected'; ?>>Arial</option>
                <option value="new-roman" style="font-family: 'Times New Roman';" <?php if ($selectedFont == 'new-roman')
                    echo 'selected'; ?>>Times
                    New Roman</option>
                <option value="Pacifico" style="font-family: 'Pacifico';" <?php if ($selectedFont == 'Pacifico')
                    echo 'selected'; ?>>Pacifico
                </option>
                <option value="opensans" style="font-family: 'Open Sans';" <?php if ($selectedFont == 'opensans')
                    echo 'selected'; ?>>Open Sans
                </option>
                <option value="winky" style="font-family: 'Winky Rough';" <?php if ($selectedFont == 'winky')
                    echo 'selected'; ?>>Winky Rough
                </option>
                <option value="roboto-c" style="font-family: 'Roboto Condensed';" <?php if ($selectedFont == 'roboto-c')
                    echo 'selected'; ?>>Roboto Condensed
                </option>
                <option value="roboto-m" style="font-family: 'Roboto Mono';" <?php if ($selectedFont == 'roboto-m')
                    echo 'selected'; ?>>Roboto Mono
                </option>
                <option value="playfair-d" style="font-family: 'Playfair Display';" <?php if ($selectedFont == 'playfair-d')
                    echo 'selected'; ?>>Playfair Display
                </option>
                <option value="playwrite" style="font-family: 'Playwrite AU QLD';" <?php if ($selectedFont == 'playwrite')
                    echo 'selected'; ?>>Playwrite AU QLD
                </option>
                <option value="courgette" style="font-family: 'Courgette';" <?php if ($selectedFont == 'courgette')
                    echo 'selected'; ?>>Courgette
                </option>
                <option value="indie-flower" style="font-family: 'Indie Flower';" <?php if ($selectedFont == 'indie-flower')
                    echo 'selected'; ?>>Indie Flower
                </option>
                <option value="sunshiney" style="font-family: 'Sunshiney';" <?php if ($selectedFont == 'sunshiney')
                    echo 'selected'; ?>>Sunshiney
                </option>
                <option value="bricolage-g" style="font-family: 'Bricolage Grotesque';" <?php if ($selectedFont == 'bricolage-g')
                    echo 'selected'; ?>>Bricolage
                    Grotesque
                </option>
                <option value="grand-hotel" style="font-family: 'Grand Hotel';" <?php if ($selectedFont == 'grand-hotel')
                    echo 'selected'; ?>>Grand Hotel
                </option>
                <option value="sniglet" style="font-family: 'Sniglet';" <?php if ($selectedFont == 'sniglet')
                    echo 'selected'; ?>>Sniglet
                </option>
                <option value="redressed" style="font-family: 'Redressed';" <?php if ($selectedFont == 'redressed')
                    echo 'selected'; ?>>Redressed
                </option>
            </select>

            <label for="unlockDate">Unlock Date</label>
            <?php date_default_timezone_set('Asia/Karachi'); ?>
            <input type="date" id="unlockDate" name="unlockDate" class="capsule-input"
                value="<?php echo isset($_SESSION['old_unlockDate']) ? htmlspecialchars($_SESSION['old_unlockDate']) : ''; ?>"
                min="<?php echo date('Y-m-d'); ?>" required>

            <label for="unlockTime">Unlock Time</label>
            <input type="time" id="unlockTime" name="unlockTime" class="capsule-input"
                value="<?php echo isset($_SESSION['old_unlockTime']) ? htmlspecialchars($_SESSION['old_unlockTime']) : ''; ?>"
                required>

            <button type="submit" name="save-capsule-btn">Save Capsule</button>
        </form>

    </div>
</main>

<?php
unset(
    $_SESSION['old_title'],
    $_SESSION['old_message'],
    $_SESSION['old_unlockDate'],
    $_SESSION['old_unlockTime'],
    $_SESSION['old_font']
);
?>

<script>
    const fontMap = {
        "arial": "Arial",
        "new-roman": "Times New Roman",
        "Pacifico": "\"Pacifico\", cursive",
        "opensans": "Open Sans",
        "winky": "Winky Rough",
        "roboto-c": "Roboto Condensed",
        "roboto-m": "Roboto Mono",
        "playfair-d": "Playfair Display",
        "playwrite": "Playwrite AU QLD",
        "courgette": "Courgette",
        "indie-flower": "Indie Flower",
        "sunshiney": "Sunshiney",
        "bricolage-g": "Bricolage Grotesque",
        "grand-hotel": "Grand Hotel",
        "sniglet": "Sniglet",
        "redressed": "Redressed"
    };

    const fontSelect = document.querySelector("select[name='font']");
    const messageInput = document.getElementById("message");

    function applyFont() {
        const selectedValue = fontSelect.value;
        const fontFamily = fontMap[selectedValue] || "Arial";
        messageInput.style.fontFamily = fontFamily;
        fontSelect.style.fontFamily = fontFamily;
    }

    fontSelect.addEventListener("change", applyFont);
    applyFont(); 
</script>



<?php include 'footer.php' ?>