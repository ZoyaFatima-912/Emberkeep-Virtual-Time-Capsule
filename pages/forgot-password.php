<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forgot Password | Emberkeep</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Michroma&family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>
    <div class="forget-container">
        <div class="forget-card">
            <div class="forget-header">
                <h1>Emberkeep</h1>
                <p>Reset your password</p>
            </div>

            <div class="forget-icon">
                <i class="fa-solid fa-key"></i>
            </div>

            <form action="../queries/reset-password-query.php" method="POST">
                <div class="input-group">
                    <i class="input-icon fa-solid fa-envelope"></i>
                    <input type="email" class="form-control" placeholder="Enter your email" id="email-input"
                        name="email" required autofocus>
                </div>

                <button class="btn-continue" name="continue-pass-btn">Continue</button>

                <?php if (isset($_SESSION['forgot_error'])): ?>
                    <div class="alert-message alert-error">
                        <?php echo $_SESSION['forgot_error']; ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['forgot_message'])): ?>
                    <div class="alert-message alert-success">
                        <?php echo $_SESSION['forgot_message']; ?>
                    </div>
                <?php endif; ?>
            </form>

            <div class="back-to-login">
                <a href="./login.php"><i class="fa-solid fa-arrow-left me-2"></i>Back to Login</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>

<?php
unset(
    $_SESSION['forgot_error'],
    $_SESSION['forgot_message']
);
?>