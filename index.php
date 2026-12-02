<?php
require __DIR__ . "/includes/bootstrap.php";
$page = "Home";
$projects = rows(
    "SELECT p.*, c.slug door_slug,c.title door_title FROM projects p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.sort_order,p.id",
);
$experience = rows("SELECT * FROM experience ORDER BY start_date DESC");
$education = rows("SELECT * FROM education ORDER BY start_date DESC");
$skills = rows("SELECT * FROM skills ORDER BY category,sort_order,name");
require "includes/header.php";
?>
<main>
  <section class="hero wrap">
    <div class="hero-copy">
      <p class="eyebrow"><i></i> Independent builder · Hyderabad, Pakistan</p>
      <p class="hero-greeting">Hi, I’m</p>
      <h1>Syeda Sara Shah<span class="name-period">.</span></h1>
      <p class="lead">I am a</p>
      <div
        class="notepad"
        id="notepad"
        tabindex="0"
        role="button"
        aria-label="Role notepad. Click, swipe up, or use arrow keys to flip pages"
        aria-keyshortcuts="ArrowUp ArrowDown ArrowLeft ArrowRight"
      >
        <div class="coil" aria-hidden="true">
          <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span
          ><span></span>
        </div>
        <div class="pad-sheet pad-under">
          <span class="sheet-front"><b>App Developer</b><small>02 / 06</small></span
          ><span class="sheet-back" aria-hidden="true"></span>
        </div>
        <div class="pad-sheet pad-current current">
          <span class="sheet-front" aria-live="polite"
            ><b class="pad-role">Web Developer</b><small class="page-count">01 / 06</small></span
          ><span class="sheet-back" aria-hidden="true"></span>
        </div>
      </div>
      <div class="actions">
        <a class="pill solid" href="contact.php">Start a project <span>↗</span></a
        ><a class="pill outline" href="projects.php">See my work</a>
      </div>
    </div>
    <div class="portrait-wrap" id="portrait-wrap">
      <img class="portrait portrait-color" src="assets/img/sara-shah-cutout.png" alt="Portrait of Syeda Sara Shah" />
      <img class="portrait portrait-brush" src="assets/img/sara-shah-cutout.png" alt="" aria-hidden="true" />
      <button class="ability" id="ability" aria-expanded="false" aria-controls="ability-card">My ability card</button>
      <div class="ability-card" id="ability-card" hidden>
        <button class="ability-close" id="ability-close" aria-label="Close ability card">×</button
        ><b>My ability card</b>
        <p>React Native · Expo · TypeScript · Flutter · API integration · Data analytics</p>
        <a href="skills.php">Explore my experience →</a>
      </div>
    </div>
    <div class="hero-foot">
      <span>AVAILABLE FOR OPPORTUNITIES</span><span>REMOTE FRIENDLY</span><span>SCROLL TO EXPLORE ↓</span>
    </div>
  </section>
  <section class="doors-section" id="doors">
    <div class="wrap">
      <p class="eyebrow">A little of everything, built with intent</p>
      <h2>Magic happens<br />behind the doors.</h2>
      <div class="doors">
        <?php foreach (
            rows("SELECT * FROM categories ORDER BY sort_order")
            as $door
        ):
            $roomProject =
                array_values(
                    array_filter(
                        $projects,
                        fn($p) => ($p["door_slug"] ?? "") === $door["slug"],
                    ),
                )[0] ?? null; ?><a
          class="door"
          data-room-project="<?= e($roomProject["title"] ?? $door["title"]) ?>"
          data-room-description="<?= e(
              $roomProject["short_description"] ?? $door["subtitle"],
          ) ?>"
          style="--door: <?= e($door["color"]) ?>"
          href="projects.php?door=<?= e($door["slug"]) ?>"
          ><span class="door-number">0<?= (int) $door[
              "sort_order"
          ] ?></span><b><?= e(strtoupper($door["title"])) ?></b
          ><span class="door-go">Come inside →</span>
          <div class="door-info">
            <strong><?= e($door["subtitle"]) ?></strong>
            <ul>
              <?php foreach (
                  array_slice(explode(";", $door["bullets"]), 0, 5)
                  as $bullet
              ): ?>
              <li><?= e(trim($bullet)) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <i></i></a
        ><?php
        endforeach; ?>
      </div>
    </div>
  </section>
  <section class="wrap home-work">
    <p class="eyebrow">Selected work</p>
    <h2>Built for people<br />and real problems.</h2>
    <div class="project-grid">
      <?php foreach (array_slice($projects, 0, 3) as $project): ?>
      <article class="project-card">
        <span class="eyebrow"><?= e(
            $project["door_title"] ?? "Project",
        ) ?></span>
        <h3><?= e($project["title"]) ?></h3>
        <p><?= e($project["short_description"]) ?></p>
        <a href="projects.php?door=<?= e(
            $project["door_slug"] ?? "",
        ) ?>">View project →</a>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="wrap story-preview" id="my-story">
    <p class="eyebrow">My story · What I work with</p>
    <h2>Let’s go back<br />in time.</h2>
    <div class="story-preview-grid">
      <div>
        <span class="eyebrow">EXPERIENCE & EDUCATION</span>
        <div class="preview-timeline">
          <?php
          foreach (array_slice($experience, 0, 3) as $item): ?>
          <article>
            <span class="eyebrow"><?= e(
                strtoupper(date("M Y", strtotime($item["start_date"]))),
            ) ?> — <?= e(
     $item["end_date"]
         ? strtoupper(date("M Y", strtotime($item["end_date"])))
         : "PRESENT",
 ) ?></span>
            <h3><?= e($item["role"]) ?></h3>
            <b><?= e($item["organization"]) ?></b>
            <p><?= e($item["description"]) ?></p>
          </article>
          <?php endforeach;
          foreach (array_slice($education, 0, 1) as $item): ?>
          <article>
            <span class="eyebrow">EDUCATION</span>
            <h3><?= e($item["qualification"]) ?></h3>
            <b><?= e($item["institution"]) ?></b>
            <p><?= e($item["details"]) ?></p>
          </article>
          <?php endforeach;
          ?>
        </div>
      </div>
      <div>
        <span class="eyebrow">MY TOOLS</span>
        <div class="preview-skills"><?php foreach (
            $skills
            as $skill
        ): ?><span><?= e($skill["name"]) ?></span><?php endforeach; ?></div>
        <a class="pill outline" href="skills.php">Full story & skills →</a>
      </div>
    </div>
  </section>
</main>
<?php require "includes/footer.php"; ?>
