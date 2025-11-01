<?php
session_start();
include '../pages/connection.php';
if (!(isset($_SESSION['username']))) {
    header("location: ../pages/login.php");
    exit();
}

$username = $_SESSION['username'];

$query = "SELECT * FROM `user_info` WHERE `username` = '$username'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
}

$current_page = basename($_SERVER['PHP_SELF']);

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keeper's Leap | AI Assistant</title>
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
        href="https://fonts.googleapis.com/css2?family=Michroma&family=Pacifico&family=Playwrite+AU+QLD:wght@100..400&family=Winky+Rough:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <!-- favicon -->
    <link rel="shortcut icon" href="../Assets/logo/emberkeep-sorting-hat.png" type="image/x-icon">
    <!-- custom css -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="main.css">
</head>

<body>
    <header>
        <!-- navbar starts -->
        <nav class="navbar navbar-expand-lg border-bottom border-black capsule-nav">
            <div class="container-fluid">
                <a class="navbar-brand capsule-logo ms-4" href="../pages/index.php">Emberkeep</a>
                <button class="navbar-toggler nav-bars-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <!-- <span class="navbar-toggler-icon"></span> -->
                    <i class="fa-solid fa-bars nav-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <a class="nav-link capsule-nav-items" href="../pages/index.php">Home</a>
                        <a class="nav-link capsule-nav-items" href="../pages/about-us.php">About us</a>
                        <a class="nav-link capsule-nav-items <?php if ($current_page == 'chatbot.php') {
                            echo 'active-nav';
                        } ?>" href="chatbot.php">AI Chatbot</a>
                        <a class="nav-link capsule-nav-items" href="../pages/your-capsules.php">Your capsules</a>
                        <a class="nav-link capsule-nav-items" href="../pages/explore-capsules.php">Explore capsules</a>
                        <a class="nav-link capsule-nav-items" href="../pages/keepers.php">Keepers</a>
                        <a class="nav-link capsule-nav-items" href="../pages/help.php">Help</a>
                    </div>
                    <div class="navbar-nav ms-auto">
                        <a class="nav-link capsule-nav-items nav-items-r create-btn" href="../pages/capsule.php">Create
                            Time
                            Capsule</a>
                        <a class="nav-link capsule-nav-items nav-items-r user-icon hover-container"
                            href="../pages/account.php" style="margin-right:10px"><img
                                src="../Assets/profile-pics/<?php echo $row['profile_pic']; ?>" alt="Profile-pic"
                                id="header-profile-img">
                            <div class="hover-text">
                                <?php echo $username; ?>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
        <!-- navbar ends -->
    </header>


    <body>

        <main class="cb-chat-container chatbot-main">
            <header class="cb-chat-header pt-5">
                <h1>Keeper's Leap Your AI Assistant</h1>
                <p class="cb-subtitle">Ask me anything about time capsules and memories</p>
            </header>

            <section id="messages" class="cb-messages">
                <div class="cb-message cb-model">
                    <p>👋 Hi, I'm your AI assistant. How can I help you today?</p>
                </div>
            </section>

            <form id="chat-form" class="cb-input-area" autocomplete="off">
                <div class="cb-input-wrapper">
                    <input id="chat-input" type="text" placeholder="Type your message..." />
                    <button type="submit" class="cb-send-btn"><i class="fa-regular fa-paper-plane"></i></button>
                </div>
            </form>
        </main>

        <footer class="footer-wrapper bg-white border-top pt-5 pb-3">
            <div class="container">
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-3 col-sm-6 col-12 mb-4 footer-left p-3">
                        <h5 class="footer-logo fw-bold">Emberkeep</h5>
                        <p class="footer-desc small text-muted">
                            Emberkeep – Keep the embers of your past alive.
                        </p>
                        <p class="footer-contact small">
                            Emberkeep helps you treasure memories, reveal them at the perfect moment, and connect
                            through the
                            stories that shape us.
                        </p>
                    </div>

                    <!-- Getting Started -->
                    <div class="col-md-3 col-sm-6 col-12 mb-4 p-3">
                        <h6 class="footer-heading fw-bold">Getting Started</h6>
                        <ul class="list-unstyled small links-footer">
                            <li><a href="about-us.php">About us</a></li>
                            <li><a href="capsule.php">Create Capsule</a></li>
                            <li><a href="your-capsules.php">Your Capsules</a></li>
                            <li><a href="explore-capsules.php">Explore Capsules</a></li>
                            <li><a href="help.php">Help and complaints</a></li>
                        </ul>
                    </div>

                    <!-- Company -->
                    <div class="col-md-3 col-sm-6 col-12 mb-4 p-3">
                        <h6 class="footer-heading fw-bold">Connect</h6>
                        <ul class="list-unstyled small" style="color: #555;">
                            <li>Helps you connect with people through your memories.</li>
                            <li>Get your own AI Chatbot to help you along the way and make your experience more special.
                            </li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div class="col-md-3 col-sm-6 col-12 mb-4 p-3">
                        <h6 class="footer-heading fw-bold">Contact Us</h6>
                        <ul class="list-unstyled small" style="color: #555;">
                            <li class="pb-2"><i class="fa-solid fa-phone"></i> +92 331 0277115</li>
                            <li class="pb-2"><i class="fa-solid fa-envelope"></i> emberkeep.capsule@gmail.com</li>
                            <li class="pb-2"><i class="fa-solid fa-location-dot"></i> Aptech, Metro Stargate, Karachi
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Row -->
                <div class="row footer-bottom border-top pt-3 mt-3 align-items-center">
                    <div class="col-md-4 small text-muted text-center text-md-start mb-2 mb-md-0">
                        ©2025 Emberkeep – All rights reserved
                    </div>
                    <div class="col-md-4 text-center footer-policies small mb-2 mb-md-0">
                        <a href="terms-conditions.php">Terms & Conditions</a> |
                        <a href="privacy-policy.php">Privacy Policy</a>
                    </div>
                    <div class="col-md-4 text-center text-md-end footer-socials">
                        <a href="https://www.instagram.com/emberkeep_capsule/" target="_blank"><i
                                class="fa-brands fa-instagram"></i></a>
                        <a href="https://www.facebook.com/profile.php?id=61579422091480" target="_blank"><i
                                class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.pinterest.com/emberkeepcapsule/" target="_blank"><i
                                class="fa-brands fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- 🔹 Load Marked.js for Markdown support -->
        <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

        <script>
            const API_BASE = "http://localhost:9000/api/chat"; // Node backend URL

            const messagesEl = document.getElementById("messages");
            const form = document.getElementById("chat-form");
            const input = document.getElementById("chat-input");

            function appendMessage(role, text) {
                const wrapper = document.createElement("div");
                wrapper.className = role === "user" ? "cb-message cb-user" : "cb-message cb-model";

                // 🔹 Convert AI text from Markdown → HTML
                if (role === "model") {
                    wrapper.innerHTML = marked.parse(text);
                } else {
                    // user text stays plain (avoid injections)
                    const p = document.createElement("p");
                    p.textContent = text;
                    wrapper.appendChild(p);
                }

                messagesEl.appendChild(wrapper);
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }

            form.addEventListener("submit", async (e) => {
                e.preventDefault();
                const prompt = input.value.trim();
                if (!prompt) return;
                appendMessage("user", prompt);
                input.value = "";

                // typing indicator
                const typing = document.createElement("div");
                typing.className = "cb-message cb-model cb-typing";
                typing.innerHTML = "<p>Typing...</p>";
                messagesEl.appendChild(typing);
                messagesEl.scrollTop = messagesEl.scrollHeight;

                try {
                    const res = await fetch(API_BASE, {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({ prompt })
                    });
                    const data = await res.json();
                    typing.remove();
                    if (res.ok) {
                        appendMessage("model", data.output || "No response");
                    } else {
                        appendMessage("model", "Error: " + (data.error || res.statusText));
                    }
                } catch (err) {
                    typing.remove();
                    appendMessage("model", "Network error: " + err.message);
                }
            });
        </script>




        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../js/script-1.js"></script>
        <script src="../js/script-2.js"></script>
    </body>

</html>