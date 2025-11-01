<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup | Emberkeep</title>
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Michroma&family=Pacifico&family=Playwrite+AU+QLD:wght@100..400&family=Winky+Rough:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="../css/login.css">
</head>

<body>
    <div class="signup-container">
        <div class="signup-card">
            <!-- Welcome Section -->
            <div class="welcome-section col-lg-5">
                <div class="welcome-content text-center">
                    <img src="../Assets/images/signup-image.png" alt="Emberkeep Logo" class="welcome-logo">
                    <h1>Emberkeep</h1>
                    <!-- <p>"Keep the embers of your past alive"</p>
                    <p>Create your time capsule now and preserve your memories for the future.</p> -->
                </div>
            </div>

            <!-- Form Section -->
            <div class="form-section col-lg-7">
                <div class="form-header">
                    <h2>Create Your Account</h2>
                    <p>"Keep the embers of your past alive"</p>
                </div>

                <form id="signup-form" action="../queries/register-query.php" method="POST">
                    <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert-message alert-error">
                                <?php
                                echo $_SESSION['error'];
                                unset($_SESSION['error']);
                                ?>
                            </div>
                    <?php endif; ?>

                    <div class="input-group">
                        <i class="input-icon fa-solid fa-user"></i>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?php echo isset($_SESSION['signup_name']) ? htmlspecialchars($_SESSION['signup_name']) : ''; ?>"
                            placeholder="Enter your full name" required>
                    </div>

                    <div class="input-group">
                        <i class="input-icon fa-solid fa-envelope"></i>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo isset($_SESSION['signup_email']) ? htmlspecialchars($_SESSION['signup_email']) : ''; ?>"
                            placeholder="name@example.com" required>
                    </div>
 
                    <div class="input-group">
                        <i class="input-icon fa-solid fa-at"></i>
                        <input type="text" class="form-control" id="username" name="username"
                            placeholder="Choose a username"
                            value="<?php echo isset($_SESSION['signup_username']) ? htmlspecialchars($_SESSION['signup_username']) : ''; ?>"
                            required>
                    </div>

                    <div class="input-group">
                        <i class="input-icon fa-solid fa-lock"></i>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Enter a password" required style="padding-right: 45px;">
                        <i class="password-toggle fa-solid fa-eye" id="eye-pass"></i>
                    </div>

                    <div class="input-group">
                        <i class="input-icon fa-solid fa-phone"></i>
                        <input type="tel" class="form-control" id="contact" name="contact"
                            placeholder="e.g. 03XXXXXXXXX"
                            value="<?php echo isset($_SESSION['signup_contact']) ? htmlspecialchars($_SESSION['signup_contact']) : ''; ?>"
                            required>
                    </div>

                    <div class="form-check agree-terms">
                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" class="terms-link terms-modal" id="terms-modal-trigger">Terms and
                                Conditions</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-signup" name="signup-btn">Create Account</button>

                    <div class="login-link">
                        Already have an account? <a href="./login.php">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Terms Modal - RESTORED ORIGINAL CLASSES -->
    <div class="terms-modal-wrapper hide-terms">
        <div class="close-terms-field ms-3"><i class="fa-solid fa-xmark"></i></div>
        <div class="terms-container modal-terms-container">
            <div class="modal-content">
                <h2 style="font-family:'Pacifico';">Terms and Conditions</h2>
                <div class="terms-box">

                    <h3>1. Acceptance of Terms</h3>
                    <p>By using this website, you agree to these Terms and Conditions. If you do not agree, do not use
                        the service.</p>

                    <h3>2. User Responsibilities</h3>
                    <ul>
                        <li>You are responsible for the content you store in your time capsule (text, images, videos,
                            etc.).</li>
                        <li>Do not upload illegal, harmful, or offensive material (e.g., hate speech, threats, explicit
                            content).</li>
                    </ul>

                    <h3>3. Time Capsule Rules</h3>
                    <ul>
                        <li>Once locked, a time capsule cannot be edited or deleted until its unlock date.</li>
                        <li>You must provide a valid future unlock date.</li>
                        <li>You choose whether a capsule is private (only you can access it) or public (visible to
                            others).</li>
                        <li>If set to public, anyone with the link may view it after the unlock date.</li>
                    </ul>

                    <h3>4. Public Capsules & Copyright</h3>
                    <ul>
                        <li>By making a capsule public, you confirm you own the rights to the content or have permission
                            to share it.</li>
                        <li>Do not publicly share copyrighted material unless you have legal rights to do so.</li>
                        <li>Other users may view and share public capsules, but cannot claim ownership of your content.
                        </li>
                    </ul>

                    <h3>5. Privacy & Data</h3>
                    <ul>
                        <li>We store your data securely but cannot guarantee absolute security (e.g., hacking risks).
                        </li>
                        <li>Private capsules are only accessible to you (unless you share the link manually).</li>
                        <li>We may delete inactive accounts or expired capsules after a reasonable period.</li>
                    </ul>

                    <h3>6. Prohibited Content</h3>
                    <ul>
                        <li>Illegal material (pirated content, threats, etc.).</li>
                        <li>Malware, viruses, or spam.</li>
                        <li>Private information of others without consent.</li>
                    </ul>

                    <h3>7. Account Termination</h3>
                    <p>We may suspend or delete accounts that violate these terms, without refund (if paid).</p>

                    <h3>8. Disclaimer</h3>
                    <p>We do not guarantee that capsules will always be accessible (server issues, legal reasons, etc.).
                        We are not liable for lost, damaged, or corrupted data. Public content is shared at your own
                        risk—we cannot control how others use it.</p>

                    <h3>9. Changes to Terms</h3>
                    <p>We may update these terms. Continued use means you accept the changes.</p>

                    <h3>10. Contact</h3>
                    <p>For questions, contact: <a href="mailto:emberkeep.capsule@gmail.com"
                            target="_blank">emberkeep.capsule@gmail.com</a></p>

                    <div class="d-flex justify-content-between mt-4">
                        <button class="btn-accept">Accept</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    unset(
        $_SESSION['signup_name'],
        $_SESSION['signup_email'],
        $_SESSION['signup_username'],
        $_SESSION['signup_contact']
    );
    ?>

    <!-- bootstrap cdn -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>

    <script src="../js/script-1.js"></script>
</body>

</html>