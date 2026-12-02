<?php require "auth.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    db()
        ->prepare("DELETE FROM messages WHERE id=?")
        ->execute([(int) $_POST["id"]]);
}
?><!doctype html>
<html>
  <meta charset="utf-8" /><link rel="stylesheet" href="../assets/css/style.css" />
  <main class="wrap inner-page">
    <a href="dashboard.php">← Admin</a>
    <h1>Messages</h1>
    <?php foreach (
        rows("SELECT * FROM messages ORDER BY created_at DESC")
        as $m
    ): ?>
    <article class="project-card">
      <h2><?= e($m["subject"]) ?></h2>
      <p><?= e($m["name"]) ?> · <?= e($m["email"]) ?> · <?= e(
     $m["created_at"],
 ) ?></p>
      <p><?= nl2br(e($m["message"])) ?></p>
      <form method="post">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $m[
    "id"
] ?>" /><button class="text-button">
          Delete
        </button>
      </form>
    </article>
    <?php endforeach; ?>
  </main>
</html>
