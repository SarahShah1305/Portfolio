<?php require "auth.php";
$notice = "";
$edit = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $id = (int) ($_POST["id"] ?? 0);
    if (($_POST["action"] ?? "") === "delete") {
        db()
            ->prepare("DELETE FROM experience WHERE id=?")
            ->execute([$id]);
        $notice = "Experience entry deleted.";
    } else {
        $role = trim($_POST["role"] ?? "");
        $organization = trim($_POST["organization"] ?? "");
        $start = $_POST["start_date"] ?? "";
        $end = $_POST["end_date"] ?: null;
        $description = trim($_POST["description"] ?? "");
        if (!$role || !$organization || !$start || !$description) {
            $notice =
                "Role, organization, start date and description are required.";
        } elseif (($_POST["action"] ?? "") === "update") {
            db()
                ->prepare(
                    "UPDATE experience SET role=?,organization=?,start_date=?,end_date=?,description=? WHERE id=?",
                )
                ->execute([
                    $role,
                    $organization,
                    $start,
                    $end,
                    $description,
                    $id,
                ]);
            $notice = "Experience entry updated.";
        } else {
            db()
                ->prepare(
                    "INSERT INTO experience(role,organization,start_date,end_date,description) VALUES(?,?,?,?,?)",
                )
                ->execute([$role, $organization, $start, $end, $description]);
            $notice = "Experience entry added.";
        }
    }
}
if (isset($_GET["edit"])) {
    $s = db()->prepare("SELECT * FROM experience WHERE id=?");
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
    <h1>Experience</h1>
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
      /><label>Role<input name="role" required value="<?= e(
          $edit["role"] ?? "",
      ) ?>" /></label
      ><label>Organization<input name="organization" required value="<?= e(
          $edit["organization"] ?? "",
      ) ?>" /></label>
      <div class="form-row">
        <label>Start date<input type="date" name="start_date" required value="<?= e(
            $edit["start_date"] ?? "",
        ) ?>" /></label
        ><label>End date<input type="date" name="end_date" value="<?= e(
            $edit["end_date"] ?? "",
        ) ?>" /></label>
      </div>
      <label>Description<textarea name="description" required rows="4"><?= e(
          $edit["description"] ?? "",
      ) ?></textarea></label
      ><button class="pill solid"><?= $edit
          ? "Save changes"
          : "Add experience" ?></button>
    </form>
    <?php foreach (
        rows("SELECT * FROM experience ORDER BY start_date DESC")
        as $x
    ): ?>
    <article class="project-card">
      <span class="eyebrow"><?= e($x["start_date"]) ?> — <?= e(
     $x["end_date"] ?: "PRESENT",
 ) ?></span>
      <h2><?= e($x["role"]) ?></h2>
      <p><?= e($x["organization"]) ?></p>
      <div class="admin-actions">
        <a class="pill outline" href="?edit=<?= (int) $x["id"] ?>">Edit</a>
        <form method="post" onsubmit="return confirm('Delete this experience entry?');">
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
