<?php 
$title = "Help | Emberkeep";
include 'header.php'; 
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>
 
<main class="mb-5">

  <!-- SUPPORT-SECTION -->


  <div class="main-heading mt-5">
    <h1 class="capsule">Need Assistance?</h1>
  </div>
  <p class="support-text"> <span>If you're feeling overwhelmed, remember you don't have to face it alone.</span><br>
    <span>Reach out and get the help you need.</span>
  </p>
  <form class="email-help" action="../queries/send-email-query.php" method="POST"> <input type="email" name="user_email" class="ps-2"
      placeholder="Your email..." required /> <input type="text" class="ps-2" name="message" placeholder="Ask a question..."
      required /> <button type="submit" class="search-button">Send</button> </form>

  <!-- SUPPORT-SECTION-ENDED -->

  <!-- CARDS-SECTION-->
  <div class="help-cards">
    <div class="card">
      <div class="icon-box"> <i class="fa-solid fa-rocket"></i> </div>
      <h3>Getting Started</h3>
      <p>Discover how to create your first capsule , <br> add cherished memories select a future date <br> for opening ,
        & invite your loved ones <br> to join your journey.</p>
    </div>
    <div class="card">
      <div class="icon-box"> <i class="fa-solid fa-circle-check"></i> </div>
      <h3>Security & Protection</h3>
      <p>Your memories are protected with advanced encryption & customizable privacy settings. <br> Discover how we keep
        your capsules secure <br> & ensure they remain accessible only to you <br> and the people you choose.</p>
    </div>
    <div class="card">
      <div class="icon-box"> <i class="fa-solid fa-robot"></i> </div>
      <h3>AI Chatbot</h3>
      <p>Get smart suggestions for your capsules, <br> receive guidance on how to preserve <br> your memories, and connect with
     people <br> who share similar hobbies & stories.</p>
    </div>
  </div>

  <!-- CARDS-SECTION-ENDED -->

  <!-- FAQ-SECTION -->
  <div class="faq-box">
    <h3>FAQs</h3>
    <p class="faq-description">Discover everything you need to know about Emberkeep and explore additional resources.
      Can’t find the answer you’re looking for? We’re here to help.</p>
    <p class="faq-contact">Say hi at <a
        href="https://mail.google.com/mail/?view=cm&fs=1&to=emberkeep.capsule@gmail.com&su=Support%20Request&body=Hello,%0D%0A%0D%0AI%20need%20help%20with..."
        target="_blank">emberkeep.capsule@gmail.com</a></p>
    <div class="faq-item">
      <div class="faq-question"> <span>How do I create my first time capsule?</span> <span class="faq-toggle"></span>
      </div>
      <div class="faq-answer"> From the navbar, select ‘Create Time Capsule.’ Assign it a name, set an unlock date, and
        begin adding memories, photos, videos, letters, or audio to preserve and revisit in the future. </div>
    </div>
    <div class="faq-item">
      <div class="faq-question"> <span>How safe are my memories?</span> <span class="faq-toggle"></span> </div>
      <div class="faq-answer"> Every capsule is fully encrypted and securely stored, ensuring your memories remain
        private. Access is granted only to you if you choose to keep your capsule private. </div>
    </div>
    <div class="faq-item">
      <div class="faq-question"> <span>Can I make a capsule private?</span> <span class="faq-toggle"></span> </div>
      <div class="faq-answer"> You have full control over your capsules’ visibility , keep them private for yourself, or make them public for anyone with the link. You can always change your capsules' visibility. </div>
    </div>
    <div class="faq-item">
      <div class="faq-question"> <span>How does AI enhance my time capsules?</span> <span class="faq-toggle"></span>
      </div>
      <div class="faq-answer"> Our AI-powered tools help you organize your memories with ease, automatically generate
        captions or summaries for photos and videos, and make it simpler to revisit them in future in meaningful ways. </div>
    </div>
  </div>
</main>

<!-- FAQ-SECTION-ENDED -->

<?php include 'footer.php'; ?>