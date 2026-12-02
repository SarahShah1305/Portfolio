<?php require "auth.php"; ?><!doctype html>
<html lang="en">
  <meta charset="utf-8" /><link rel="stylesheet" href="../assets/css/style.css" />
  <main class="wrap inner-page">
    <p class="eyebrow">Content management</p>
    <h1>Your<br />portfolio.</h1>
    <div class="project-grid">
      <?php foreach (
          [
              "projects",
              "skills",
              "education",
              "experience",
              "categories",
              "messages",
          ]
          as $section
      ): ?><a class="project-card" href="<?= e($section) ?>.php"><h2><?= e(
    ucfirst($section),
) ?> →</h2></a><?php endforeach; ?>
    </div>
    <a href="logout.php">Log out</a>
  </main>
</html>
