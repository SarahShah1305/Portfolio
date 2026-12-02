<?php require __DIR__ . "/includes/bootstrap.php";
$page = "My story";
$experience = rows("SELECT * FROM experience ORDER BY start_date DESC");
$education = rows("SELECT * FROM education ORDER BY start_date DESC");
$skills = rows("SELECT * FROM skills ORDER BY category, sort_order");
require "includes/header.php";
?>
<main class="wrap inner-page">
  <p class="eyebrow">The story so far</p>
  <h1>Let’s go back<br />in time.</h1>
  <section class="timeline">
    <div>
      <span class="eyebrow">IN PROGRESS</span><strong class="year" id="timeline-year">2026</strong>
      <p>Curiosity to craft<br /><span id="experience-duration"></span></p>
      <span class="progress-line"></span>
    </div>
    <div class="timeline-list">
      <?php
      foreach ($experience as $job): ?>
      <article class="timeline-item">
        <span class="eyebrow"><?= e(
            strtoupper(date("M Y", strtotime($job["start_date"]))) .
                " — " .
                ($job["end_date"]
                    ? strtoupper(date("M Y", strtotime($job["end_date"])))
                    : "PRESENT"),
        ) ?></span>
        <h3><?= e($job["role"]) ?></h3>
        <b><?= e($job["organization"]) ?></b>
        <p><?= e($job["description"]) ?></p>
      </article>
      <?php endforeach;
      foreach ($education as $school): ?>
      <article class="timeline-item">
        <span class="eyebrow">EDUCATION</span>
        <h3><?= e($school["qualification"]) ?></h3>
        <b><?= e($school["institution"]) ?></b>
        <p><?= e($school["details"]) ?></p>
      </article>
      <?php endforeach;
      ?>
    </div>
  </section>
  <section class="skills-block">
    <p class="eyebrow">What I work with</p>
    <h2>Skills & tools</h2>
    <div class="skill-grid">
      <?php foreach ($skills as $skill): ?>
      <article>
        <span><?= e($skill["category"]) ?></span><b><?= e(
    $skill["name"],
) ?></b><i><em style="width: <?= max(
    5,
    min(100, (int) $skill["proficiency"]),
) ?>%"></em></i>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php require "includes/footer.php"; ?>
