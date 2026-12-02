<?php require __DIR__ . "/includes/bootstrap.php";
$page = "Projects";
$selected = $_GET["door"] ?? "";
$room = null;
if ($selected) {
    $q = db()->prepare("SELECT * FROM categories WHERE slug=?");
    $q->execute([$selected]);
    $room = $q->fetch() ?: null;
}
$projects = rows(
    "SELECT p.*,c.title door_title,c.slug door_slug,c.subtitle door_subtitle,c.bullets door_bullets FROM projects p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.sort_order,p.id",
);
$roomProjects = array_values(
    array_filter($projects, fn($x) => ($x["door_slug"] ?? "") === $selected),
);
$feature = $roomProjects[0] ?? null;
require "includes/header.php";
?>
<main class="room-page <?= $room ? "is-room" : "" ?>">
  <div class="wrap inner-page room-inner">
    <?php if (
        $room
    ): ?><a class="pill outline back-doors" href="index.php#doors">← Back to the doors</a>
    <p class="eyebrow">Inside the room · <?= e(
        strtoupper($room["subtitle"]),
    ) ?></p>
    <h1><?= e(
        $room["title"] === "Web Developer"
            ? "Web Development"
            : ($room["title"] === "App Developer"
                ? "App Development"
                : $room["title"]),
    ) ?></h1>
    <p class="room-intro"><?php
    $desc = [
        "web" =>
            "Websites, landing pages and interactive tools, built end to end from layout and interaction to responsive front-end, SEO and launch.",
        "app" =>
            "Mobile experiences shaped around useful flows, accessible interfaces and the details that make a product feel considered.",
        "uiux" =>
            "Interface and motion explorations for PocketShield, PharmaLens and other product experiences.",
        "graphic" =>
            "Event posters, social creatives and visual systems for student communities and their audiences.",
    ];
    echo e($desc[$room["slug"]] ?? "A selection of work and experiments.");
    ?></p>
    <?php if ($feature): ?>
    <article class="room-feature">
      <div class="room-copy">
        <span class="eyebrow"><?= e(
            strtoupper($feature["door_subtitle"] ?? "SELECTED PROJECT"),
        ) ?></span>
        <h2><?= e($feature["title"]) ?></h2>
        <p class="room-type"><?= e($feature["role"] ?? "Project") ?> · <?= e(
     $feature["project_year"] ?? "",
 ) ?></p>
        <p><?= e(
            $feature["long_description"] ?: $feature["short_description"],
        ) ?></p>
        <div class="tags"><?php foreach (
            explode(",", $feature["tech_tags"] ?? "")
            as $tag
        ): ?><span><?= e(trim($tag)) ?></span><?php endforeach; ?></div>
        <?php if ($feature["demo_url"] || $feature["github_url"]): ?>
        <p class="demo-link">
          <?php
          if ($feature["demo_url"]): ?><a href="<?= e(
    $feature["demo_url"],
) ?>" target="_blank" rel="noopener noreferrer">↗ Visit the live project</a
          ><?php endif;
          if ($feature["github_url"]): ?>
          <a href="<?= e(
              $feature["github_url"],
          ) ?>" target="_blank" rel="noopener noreferrer">↗ View project on GitHub</a><?php endif;
          ?>
        </p>
        <?php endif; ?>
      </div>
      <div class="monitor">
        <div class="monitor-screen">
          <?php if ($feature["image_path"]): ?><img
            src="uploads/<?= e($feature["image_path"]) ?>"
            alt="Screenshot for <?= e($feature["title"]) ?>"
            loading="lazy"
          /><?php else: ?><span class="eyebrow">PROJECT PREVIEW</span><b><?= e(
    $feature["title"],
) ?></b
          ><small><?= e($feature["short_description"]) ?></small><?php endif; ?>
        </div>
        <div class="monitor-stand"></div>
      </div>
    </article>
    <?php endif; ?>
    <div class="room-projects">
      <h2>Explore this room</h2>
      <div class="filters">
        <input
          id="project-search"
          type="search"
          placeholder="Search projects and tools…"
          aria-label="Search projects"
        /><select id="door-filter" aria-label="Filter by room">
          <option value="">All rooms</option>
          <?php foreach (
              rows("SELECT * FROM categories ORDER BY sort_order")
              as $c
          ): ?>
          <option value="<?= e($c["slug"]) ?>" <?= $selected === $c["slug"]
    ? "selected"
    : "" ?>><?= e($c["title"]) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <section class="project-grid" id="project-grid">
        <?php foreach ($projects as $item):

            $roomKey = $item["door_slug"] ?? "other";
            $roomOrder[$roomKey] = ($roomOrder[$roomKey] ?? 0) + 1;
            $alternate = $roomOrder[$roomKey] % 2 === 0;
            ?>
        <article class="project-card <?= $alternate
            ? "project-card--reverse"
            : "" ?>" data-door="<?= e(
    $item["door_slug"] ?? "",
) ?>" data-search="<?= e(
    strtolower(
        $item["title"] .
            " " .
            $item["short_description"] .
            " " .
            $item["tech_tags"] .
            " " .
            $item["role"],
    ),
) ?>">
          <div class="project-card-copy">
            <span class="eyebrow"><?= e(
                $item["door_title"] ?? "Project",
            ) ?> · <?= e($item["project_year"] ?? "") ?></span>
            <h2><?= e($item["title"]) ?></h2>
            <p><?= e($item["short_description"]) ?></p>
            <p class="tags"><?php foreach (
                explode(",", $item["tech_tags"] ?? "")
                as $tag
            ): ?><span><?= e(trim($tag)) ?></span><?php endforeach; ?></p>
            <?php if ($item["demo_url"] || $item["github_url"]): ?>
            <p class="project-links">
              <?php
              if ($item["demo_url"]): ?><a href="<?= e(
    $item["demo_url"],
) ?>" target="_blank" rel="noopener noreferrer">Live project ↗</a
              ><?php endif;
              if ($item["github_url"]): ?><a href="<?= e(
    $item["github_url"],
) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a
              ><?php endif;
              ?>
            </p>
            <?php endif; ?>
          </div>
          <div class="project-monitor">
            <div class="project-monitor-screen">
              <?php if ($item["image_path"]): ?><img
                src="uploads/<?= e($item["image_path"]) ?>"
                alt="Screenshot for <?= e($item["title"]) ?>"
                loading="lazy"
              /><?php else: ?><span class="eyebrow">PROJECT PREVIEW</span><b><?= e(
    $item["title"],
) ?></b
              ><small><?= e(
                  $item["short_description"],
              ) ?></small><?php endif; ?>
            </div>
            <div class="project-monitor-stand"></div>
          </div>
        </article>
        <?php
        endforeach; ?>
      </section>
      <p id="empty-projects" hidden>No projects match your search.</p>
    </div>
    <?php else: ?>
    <p class="eyebrow">A growing collection</p>
    <h1>Projects with<br />a point of view.</h1>
    <div class="filters">
      <input
        id="project-search"
        type="search"
        placeholder="Search projects, tools, tags…"
        aria-label="Search projects"
      /><select id="door-filter" aria-label="Filter by category">
        <option value="">All rooms</option>
        <?php foreach (
            rows("SELECT * FROM categories ORDER BY sort_order")
            as $c
        ): ?>
        <option value="<?= e($c["slug"]) ?>"><?= e($c["title"]) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <section class="project-grid" id="project-grid">
      <?php foreach ($projects as $item): ?>
      <article class="project-card" data-door="<?= e(
          $item["door_slug"] ?? "",
      ) ?>" data-search="<?= e(
    strtolower(
        $item["title"] .
            " " .
            $item["short_description"] .
            " " .
            $item["tech_tags"] .
            " " .
            $item["role"],
    ),
) ?>">
        <span class="eyebrow"><?= e(
            $item["door_title"] ?? "Project",
        ) ?> · <?= e($item["project_year"] ?? "") ?></span>
        <h2><?= e($item["title"]) ?></h2>
        <p><?= e($item["short_description"]) ?></p>
        <p class="tags"><?php foreach (
            explode(",", $item["tech_tags"] ?? "")
            as $tag
        ): ?><span><?= e(trim($tag)) ?></span><?php endforeach; ?></p>
        <p><?= e($item["long_description"]) ?></p>
        <?php if ($item["demo_url"] || $item["github_url"]): ?>
        <p class="project-links">
          <?php
          if ($item["demo_url"]): ?><a href="<?= e(
    $item["demo_url"],
) ?>" target="_blank" rel="noopener noreferrer">Live project ↗</a
          ><?php endif;
          if ($item["github_url"]): ?><a href="<?= e(
    $item["github_url"],
) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><?php endif;
          ?>
        </p>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </section>
    <p id="empty-projects" hidden>No projects match your search.</p>
    <?php endif; ?>
  </div>
</main>
<?php require "includes/footer.php"; ?>
