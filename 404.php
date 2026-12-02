<?php http_response_code(404);
require __DIR__ . "/includes/bootstrap.php";
$page = "Not found";
require "includes/header.php";
?>
<main class="wrap inner-page">
  <p class="eyebrow">404 · WRONG ROOM</p>
  <h1>This page<br />isn’t here.</h1>
  <a class="pill solid" href="index.php">Return home ↗</a>
</main>
<?php require "includes/footer.php"; ?>
