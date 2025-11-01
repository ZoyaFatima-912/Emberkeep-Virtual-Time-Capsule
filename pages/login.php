<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | Emberkeep</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Michroma&family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>Emberkeep</h1>
                <p>Sign in to continue to your account</p>
            </div>

            <form action="../queries/register-query.php" id="login-form" method="POST">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert-message alert-error">
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['forgot_message'])): ?>
                    <div class="alert-message alert-success">
                        <?php
                        echo $_SESSION['forgot_message'];
                        unset($_SESSION['forgot_message']);
                        ?>
                    </div>
                <?php endif; ?>

                <div class="input-group">
                    <i class="input-icon fa-solid fa-user"></i>
                    <input type="text" name="username" class="form-control" placeholder="Username"
                        value="<?php echo isset($_SESSION['login_name']) ? htmlspecialchars($_SESSION['login_name']) : ''; ?>"
                        required>
                </div>

                <div class="input-group">
                    <i class="input-icon fa-solid fa-lock"></i>
                    <input type="password" name="password" class="form-control" placeholder="Password" id="password"
                        required style="padding-right: 45px;">
                    <i class="password-toggle fa-solid fa-eye" id="eye-pass"></i>
                </div>

                <div class="forgot-password">
                    <a href="./forgot-password.php">Forgot Password?</a>
                </div>

                <button type="submit" name="login-btn" class="btn-login">Login</button>

                <div class="register-link">
                    Don't have an account? <a href="./signup.php">Sign up</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>

    <script src="../js/script-1.js"></script>
</body>

</html>

<?php
unset($_SESSION['login_name']);
?>