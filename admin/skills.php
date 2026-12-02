<?php require "auth.php";
$notice = "";
$edit = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $id = (int) ($_POST["id"] ?? 0);
    if (($_POST["action"] ?? "") === "delete") {
        db()
            ->prepare("DELETE FROM skills WHERE id=?")
            ->execute([$id]);
        $notice = "Skill deleted.";
    } else {
        $name = trim($_POST["name"] ?? "");
        $category = trim($_POST["category"] ?? "");
        $level = filter_var($_POST["proficiency"] ?? "", FILTER_VALIDATE_INT);
        if (
            !$name ||
            !$category ||
            $level === false ||
            $level < 0 ||
            $level > 100
        ) {
            $notice = "Enter a name, category, and proficiency from 0 to 100.";
        } elseif (($_POST["action"] ?? "") === "update") {
            db()
                ->prepare(
                    "UPDATE skills SET name=?,category=?,proficiency=? WHERE id=?",
                )
                ->execute([$name, $category, $level, $id]);
            $notice = "Skill updated.";
        } else {
            db()
                ->prepare(
                    "INSERT INTO skills(name,category,proficiency) VALUES(?,?,?)",
                )
                ->execute([$name, $category, $level]);
            $notice = "Skill added.";
        }
    }
}
if (isset($_GET["edit"])) {
    $s = db()->prepare("SELECT * FROM skills WHERE id=?");
    $s->execute([(int) $_GET["edit"]]);
    $edit = $s->fetch() ?: null;
}
?><!doctype html>
<html lang="en">
  <meta charset="utf-8" /><meta name="viewport" content="width=device-width" /><link
    rel="stylesheet"
    href="../assets/css/style.css"
  />
  <main class="wrap inner-page admin-page">
    <a href="dashboard.php">← Admin</a>
    <h1>Skills</h1>
    <?php if ($notice): ?>
    <p class="notice"><?= e($notice) ?></p>
    <?php endif; ?>
    <form class="contact-form" method="post">
      <?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit
    ? "update"
    : "save" ?>" /><input
        type="hidden"
        name="id"
        value="<?= (int) ($edit["id"] ?? 0) ?>"
      /><label>Name<input name="name" required value="<?= e(
          $edit["name"] ?? "",
      ) ?>" /></label
      ><label>Category<input name="category" required value="<?= e(
          $edit["category"] ?? "",
      ) ?>" /></label
      ><label>Proficiency<input type="number" min="0" max="100" name="proficiency" value="<?= e(
          $edit["proficiency"] ?? 70,
      ) ?>" /></label
      ><button class="pill solid"><?= $edit
          ? "Save changes"
          : "Add skill" ?></button>
    </form>
    <?php foreach (
        rows("SELECT * FROM skills ORDER BY category,name")
        as $x
    ): ?>
    <article class="admin-row">
      <b><?= e($x["name"]) ?></b><span><?= e($x["category"]) ?> · <?= (int) $x[
     "proficiency"
 ] ?>%</span><a href="?edit=<?= (int) $x["id"] ?>">Edit</a>
      <form method="post">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $x[
    "id"
] ?>" /><button name="action" value="delete">
          Delete
        </button>
      </form>
    </article>
    <?php endforeach; ?>
  </main>
</html>
