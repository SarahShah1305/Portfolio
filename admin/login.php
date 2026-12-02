<?php require_once __DIR__ . "/../includes/bootstrap.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $s = db()->prepare(
        "SELECT id,password_hash FROM admin_users WHERE username=?",
    );
    $s->execute([$_POST["username"] ?? ""]);
    $u = $s->fetch();
    if ($u && password_verify($_POST["password"] ?? "", $u["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $u["id"];
        header("Location: dashboard.php");
        exit();
    }
    $error = "Login details did not match.";
}
?><!doctype html>
<html lang="en">
  <meta charset="utf-8" /><meta name="viewport" content="width=device-width" /><title>Admin login</title
  ><link rel="stylesheet" href="../assets/css/style.css" />
  <main class="wrap inner-page">
    <p class="eyebrow">Private area</p>
    <h1>Admin<br />sign in.</h1>
    <?php if ($error): ?>
    <p><?= e($error) ?></p>
    <?php endif; ?>
    <form class="contact-form" method="post">
      <?= csrf_field() ?><label>Username<input name="username" required /></label
      ><label>Password<input type="password" name="password" required /></label
      ><button class="pill solid">Sign in</button>
    </form>
  </main>
</html>
