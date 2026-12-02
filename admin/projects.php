<?php
require "auth.php";
$notice = "";
$edit = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $action = $_POST["action"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);
    try {
        if ($action === "delete") {
            $s = db()->prepare("SELECT image_path FROM projects WHERE id=?");
            $s->execute([$id]);
            $old = $s->fetchColumn();
            db()
                ->prepare("DELETE FROM projects WHERE id=?")
                ->execute([$id]);
            if (
                $old &&
                preg_match('/^[a-f0-9]{36}\\.(jpg|png|webp|gif)$/', $old)
            ) {
                @unlink(__DIR__ . "/../uploads/" . $old);
            }
            $notice = "Project deleted.";
        } elseif (in_array($action, ["save", "update"], true)) {
            $title = trim($_POST["title"] ?? "");
            $short = trim($_POST["short_description"] ?? "");
            $year = trim($_POST["project_year"] ?? "");
            if (
                $title === "" ||
                $short === "" ||
                strlen($title) > 180 ||
                strlen($short) > 500
            ) {
                throw new RuntimeException(
                    "Add a title and short description within the field limits.",
                );
            }
            $cat =
                ($_POST["category_id"] ?? "") !== ""
                    ? (int) $_POST["category_id"]
                    : null;
            if ($cat !== null) {
                $s = db()->prepare(
                    "SELECT COUNT(*) FROM categories WHERE id=?",
                );
                $s->execute([$cat]);
                if (!$s->fetchColumn()) {
                    throw new RuntimeException("Choose a valid room.");
                }
            }
            $image = save_image_upload(
                "image",
                $_POST["current_image"] ?? null,
            );
            $vals = [
                $cat,
                $title,
                $short,
                trim($_POST["long_description"] ?? ""),
                trim($_POST["tech_tags"] ?? ""),
                trim($_POST["role"] ?? ""),
                $year,
                $image,
                filter_var($_POST["demo_url"] ?? "", FILTER_VALIDATE_URL)
                    ? $_POST["demo_url"]
                    : null,
                filter_var($_POST["github_url"] ?? "", FILTER_VALIDATE_URL)
                    ? $_POST["github_url"]
                    : null,
            ];
            if ($action === "update") {
                $vals[] = $id;
                db()
                    ->prepare(
                        "UPDATE projects SET category_id=?,title=?,short_description=?,long_description=?,tech_tags=?,role=?,project_year=?,image_path=?,demo_url=?,github_url=? WHERE id=?",
                    )
                    ->execute($vals);
                $notice = "Project updated.";
            } else {
                db()
                    ->prepare(
                        "INSERT INTO projects(category_id,title,short_description,long_description,tech_tags,role,project_year,image_path,demo_url,github_url) VALUES(?,?,?,?,?,?,?,?,?,?)",
                    )
                    ->execute($vals);
                $notice = "Project added.";
            }
        }
    } catch (Throwable $e) {
        $notice =
            $e instanceof PDOException
                ? "The project could not be saved. Check the values and database connection."
                : $e->getMessage();
    }
}
if (isset($_GET["edit"])) {
    $s = db()->prepare("SELECT * FROM projects WHERE id=?");
    $s->execute([(int) $_GET["edit"]]);
    $edit = $s->fetch() ?: null;
}
$projects = rows(
    "SELECT p.*,c.title door_title FROM projects p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.sort_order DESC,p.id DESC",
);
?><!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width" />
    <title>Manage projects</title>
    <link rel="stylesheet" href="../assets/css/style.css" />
  </head>
  <body>
    <main class="wrap inner-page admin-page">
      <a href="dashboard.php">← Admin</a>
      <p class="eyebrow">Portfolio room</p>
      <h1>Projects</h1>
      <?php if ($notice): ?>
      <p class="notice" role="status"><?= e($notice) ?></p>
      <?php endif; ?>
      <form class="contact-form admin-form" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit
    ? "update"
    : "save" ?>" /><input
          type="hidden"
          name="id"
          value="<?= (int) ($edit["id"] ?? 0) ?>"
        /><input type="hidden" name="current_image" value="<?= e(
            $edit["image_path"] ?? "",
        ) ?>" />
        <h2><?= $edit ? "Edit project" : "Add a project" ?></h2>
        <label>Title<input name="title" required maxlength="180" value="<?= e(
            $edit["title"] ?? "",
        ) ?>" /></label
        ><label
          >Room<select name="category_id">
            <option value="">No room</option>
            <?php foreach (
                rows("SELECT id,title FROM categories ORDER BY sort_order")
                as $c
            ): ?>
            <option value="<?= (int) $c["id"] ?>" <?= (int) ($edit[
    "category_id"
] ?? 0) === (int) $c["id"]
    ? "selected"
    : "" ?>><?= e($c["title"]) ?></option>
            <?php endforeach; ?>
          </select></label
        ><label
          >Short description<input name="short_description" required maxlength="500" value="<?= e(
              $edit["short_description"] ?? "",
          ) ?>" /></label
        ><label>Full description<textarea name="long_description" rows="4"><?= e(
            $edit["long_description"] ?? "",
        ) ?></textarea></label>
        <div class="form-row">
          <label>Role<input name="role" value="<?= e(
              $edit["role"] ?? "",
          ) ?>" /></label
          ><label>Year<input name="project_year" maxlength="20" value="<?= e(
              $edit["project_year"] ?? "",
          ) ?>" /></label>
        </div>
        <label>Technology and design tags (comma-separated)<input name="tech_tags" value="<?= e(
            $edit["tech_tags"] ?? "",
        ) ?>" /></label>
        <div class="form-row">
          <label>Demo URL<input type="url" name="demo_url" value="<?= e(
              $edit["demo_url"] ?? "",
          ) ?>" /></label
          ><label>GitHub URL<input type="url" name="github_url" value="<?= e(
              $edit["github_url"] ?? "",
          ) ?>" /></label>
        </div>
        <label
          >Project image (JPG, PNG, WebP or GIF; max 5 MB)<input
            type="file"
            name="image"
            accept="image/jpeg,image/png,image/webp,image/gif" /></label
        ><button class="pill solid" type="submit"><?= $edit
            ? "Save changes"
            : "Add project" ?></button><?php if ($edit): ?>
        <a class="pill outline" href="projects.php">Cancel</a><?php endif; ?>
      </form>
      <div class="admin-list">
        <h2>Published projects</h2>
        <?php foreach ($projects as $x): ?>
        <article class="project-card">
          <span class="eyebrow"><?= e(
              $x["door_title"] ?? "Unassigned",
          ) ?> · <?= e($x["project_year"] ?? "") ?></span>
          <h3><?= e($x["title"]) ?></h3>
          <div class="admin-actions">
            <a class="pill outline" href="?edit=<?= (int) $x["id"] ?>">Edit</a>
            <form method="post" onsubmit="return confirm('Delete this project?');">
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
      </div>
    </main>
  </body>
</html>
