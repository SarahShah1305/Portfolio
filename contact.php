<?php require __DIR__ . "/includes/bootstrap.php";
$page = "Contact";
$status = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    if (!empty($_POST["website"])) {
        $status = "Thanks, your message is on its way.";
    } elseif (!rate_ok()) {
        http_response_code(429);
        $status = "Please wait a little before sending another message.";
    } else {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $subject = trim($_POST["subject"] ?? "");
        $message = trim($_POST["message"] ?? "");
        if (
            $name &&
            filter_var($email, FILTER_VALIDATE_EMAIL) &&
            $subject &&
            strlen($message) >= 10
        ) {
            $s = db()->prepare(
                "INSERT INTO messages(name,email,subject,message,created_at) VALUES(?,?,?,?,NOW())",
            );
            $s->execute([$name, $email, $subject, $message]);
            $status = "Thanks — your message has been saved. I’ll be in touch.";
        } else {
            $status = "Please check the form fields and try again.";
        }
    }
}
require "includes/header.php";
?>
<main class="wrap inner-page contact-page">
  <p class="eyebrow">Have an idea in mind?</p>
  <h1>Let’s build<br />something.</h1>
  <p class="lead">Have a project, opportunity, or question? Send a note.</p>
  <?php if ($status): ?>
  <div class="notice" role="status"><?= e($status) ?></div>
  <?php endif; ?>
  <form class="contact-form" method="post" id="contact-form" novalidate>
    <?= csrf_field() ?><label class="honeypot">Website<input name="website" tabindex="-1" autocomplete="off" /></label>
    <div class="form-row">
      <label>Your name<input name="name" required minlength="2" maxlength="120" autocomplete="name" /></label
      ><label>Email address<input name="email" type="email" required autocomplete="email" /></label>
    </div>
    <label>Subject<input name="subject" required maxlength="180" /></label
    ><label>Message<textarea name="message" rows="5" required minlength="10" maxlength="5000"></textarea></label>
    <div class="form-feedback" aria-live="polite"></div>
    <button class="pill solid" type="submit">Send message <span>↗</span></button>
  </form>
  <div class="contact-links">
    <a href="mailto:syedasarah99900@gmail.com">syedasarah99900@gmail.com</a
    ><a href="tel:+923332747436">+92 333 2747436</a
    ><a href="https://www.linkedin.com/in/syeda-sara-shah-13s05s06s/">LinkedIn ↗</a
    ><a href="https://github.com/SarahShah1305">GitHub ↗</a>
  </div>
</main>
<?php require "includes/footer.php"; ?>
