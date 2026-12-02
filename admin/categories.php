<?php require "auth.php";
$notice = "";
$edit = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $id = (int) ($_POST["id"] ?? 0);
    if (($_POST["action"] ?? "") === "delete") {
        db()
            ->prepare("DELETE FROM categories WHERE id=?")
            ->execute([$id]);
        $notice = "Door deleted; its projects are now unassigned.";
    } else {
        $slug = strtolower(trim($_POST["slug"] ?? ""));
        $title = trim($_POST["title"] ?? "");
        $color = trim($_POST["color"] ?? "");
        $subtitle = trim($_POST["subtitle"] ?? "");
        $bullets = trim($_POST["bullets"] ?? "");
        $order = (int) ($_POST["sort_order"] ?? 0);
        if (
            !preg_match('/^[a-z0-9-]{2,60}$/', $slug) ||
            !$title ||
            !preg_match('/^#[0-9a-fA-F]{6}$/', $color) ||
            !$subtitle ||
            !$bullets
        ) {
            $notice =
                "Enter a valid slug, title, hex color, subtitle and checklist.";
        } else {
            try {
                if (($_POST["action"] ?? "") === "update") {
                    db()
                        ->prepare(
                            "UPDATE categories SET slug=?,title=?,color=?,subtitle=?,bullets=?,sort_order=? WHERE id=?",
                        )
                        ->execute([
                            $slug,
                            $title,
                            $color,
                            $subtitle,
                            $bullets,
                            $order,
                            $id,
                        ]);
                    $notice = "Door updated.";
                } else {
                    db()
                        ->prepare(
                            "INSERT INTO categories(slug,title,color,subtitle,bullets,sort_order) VALUES(?,?,?,?,?,?)",
                        )
                        ->execute([
                            $slug,
                            $title,
                            $color,
                            $subtitle,
                            $bullets,
                            $order,
                        ]);
                    $notice = "Door added.";
                }
            } catch (Throwable $e) {
                $notice =
                    "That slug is already in use or the door could not be saved.";
            }
        }
    }
}
if (isset($_GET["edit"])) {
    $s = db()->prepare("SELECT * FROM categories WHERE id=?");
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
    <h1>Doors</h1>
    <?php if ($notice): ?>
    <p class="notice"><?= e($notice) ?></p>
    <?php endif; ?>
    <form class="contact-form admin-form" method="post">
      <?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit
    ? "update"
    : "save" ?>" /><input
        type="hidden"
        name="id"
        value="<?= (int) ($edit["id"] ?? 0) ?>"
      /><label>URL slug<input name="slug" required pattern="[a-z0-9-]{2,60}" value="<?= e(
          $edit["slug"] ?? "",
      ) ?>" /></label
      ><label>Door title<input name="title" required value="<?= e(
          $edit["title"] ?? "",
      ) ?>" /></label
      ><label>Door color<input type="color" name="color" value="<?= e(
          $edit["color"] ?? "#344d6b",
      ) ?>" /></label
      ><label>Subtitle<input name="subtitle" required value="<?= e(
          $edit["subtitle"] ?? "",
      ) ?>" /></label
      ><label
        >Checklist (five items separated by semicolons)<textarea name="bullets" rows="5" required>
<?= e($edit["bullets"] ?? "") ?></textarea></label
      ><label>Order<input type="number" name="sort_order" min="1" value="<?= e(
          $edit["sort_order"] ?? 1,
      ) ?>" /></label
      ><button class="pill solid"><?= $edit
          ? "Save changes"
          : "Add door" ?></button>
    </form>
    <?php foreach (
        rows("SELECT * FROM categories ORDER BY sort_order")
        as $x
    ): ?>
    <article class="project-card">
      <span class="door-swatch" style="background: <?= e(
          $x["color"],
      ) ?>"></span>
      <h2><?= e($x["title"]) ?></h2>
      <p><?= e($x["subtitle"]) ?></p>
      <div class="admin-actions">
        <a class="pill outline" href="?edit=<?= (int) $x["id"] ?>">Edit</a>
        <form method="post" onsubmit="return confirm('Delete this door? Its projects will be unassigned.');">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $x[
    "id"
] ?>" /><button
            class="pill outline"
            name="action"
            value="delete"
          >
            Delete
          </button>
        </form>
      </div>
    </article>
    <?php endforeach; ?>
  </main>
</html>
