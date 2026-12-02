<?php require "auth.php";
$notice = "";
$edit = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $id = (int) ($_POST["id"] ?? 0);
    if (($_POST["action"] ?? "") === "delete") {
        db()
            ->prepare("DELETE FROM education WHERE id=?")
            ->execute([$id]);
        $notice = "Education entry deleted.";
    } else {
        $institution = trim($_POST["institution"] ?? "");
        $qualification = trim($_POST["qualification"] ?? "");
        $start = $_POST["start_date"] ?: null;
        $end = $_POST["end_date"] ?: null;
        $details = trim($_POST["details"] ?? "");
        if (!$institution || !$qualification) {
            $notice = "Institution and qualification are required.";
        } elseif (($_POST["action"] ?? "") === "update") {
            db()
                ->prepare(
                    "UPDATE education SET institution=?,qualification=?,start_date=?,end_date=?,details=? WHERE id=?",
                )
                ->execute([
                    $institution,
                    $qualification,
                    $start,
                    $end,
                    $details,
                    $id,
                ]);
            $notice = "Education entry updated.";
        } else {
            db()
                ->prepare(
                    "INSERT INTO education(institution,qualification,start_date,end_date,details) VALUES(?,?,?,?,?)",
                )
                ->execute([
                    $institution,
                    $qualification,
                    $start,
                    $end,
                    $details,
                ]);
            $notice = "Education entry added.";
        }
    }
}
if (isset($_GET["edit"])) {
    $s = db()->prepare("SELECT * FROM education WHERE id=?");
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
    <h1>Education</h1>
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
      /><label>Institution<input name="institution" required value="<?= e(
          $edit["institution"] ?? "",
      ) ?>" /></label
      ><label>Qualification<input name="qualification" required value="<?= e(
          $edit["qualification"] ?? "",
      ) ?>" /></label>
      <div class="form-row">
        <label>Start date<input type="date" name="start_date" value="<?= e(
            $edit["start_date"] ?? "",
        ) ?>" /></label
        ><label>End date<input type="date" name="end_date" value="<?= e(
            $edit["end_date"] ?? "",
        ) ?>" /></label>
      </div>
      <label>Details<textarea name="details" rows="3"><?= e(
          $edit["details"] ?? "",
      ) ?></textarea></label
      ><button class="pill solid"><?= $edit
          ? "Save changes"
          : "Add education" ?></button>
    </form>
    <?php foreach (
        rows("SELECT * FROM education ORDER BY start_date DESC")
        as $x
    ): ?>
    <article class="project-card">
      <h2><?= e($x["qualification"]) ?></h2>
      <p><?= e($x["institution"]) ?></p>
      <div class="admin-actions">
        <a class="pill outline" href="?edit=<?= (int) $x["id"] ?>">Edit</a>
        <form method="post" onsubmit="return confirm('Delete this education entry?');">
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
