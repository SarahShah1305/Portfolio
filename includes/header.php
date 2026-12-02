<?php $page = $page ?? ""; ?><!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta
      name="description"
      content="Portfolio of Syeda Sara Shah — Flutter developer, designer, and computer systems engineering student."
    />
    <meta property="og:title" content="Syeda Sara Shah · Portfolio" />
    <meta property="og:description" content="Building thoughtful mobile and web experiences." />
    <meta property="og:type" content="website" />
    <title><?= e($page) ?> · Syeda Sara Shah</title>
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body>
    <header class="site-header wrap">
      <a class="brand" href="index.php">SS<span>.</span></a
      ><button class="nav-toggle" aria-expanded="false" aria-controls="main-nav">Menu</button>
      <nav id="main-nav">
        <?php foreach (
            [
                "Home" => "index.php",
                "Web Development" => "projects.php?door=web",
                "App Development" => "projects.php?door=app",
                "UI/UX Design" => "projects.php?door=uiux",
                "Graphic Design" => "projects.php?door=graphic",
                "My story" => "skills.php",
                "Contact" => "contact.php",
            ]
            as $label => $url
        ): ?><a class="<?= $page === $label ? "active" : "" ?>" href="<?= e(
    $url,
) ?>"><?= e($label) ?></a><?php endforeach; ?>
      </nav>
      <div class="nav-tools">
        <span class="local-time" id="local-time">Local time</span
        ><button class="pull" id="theme-toggle" aria-label="Pull to change theme">
          <svg class="pull-cord" viewBox="0 0 40 380" aria-hidden="true">
            <path
              id="cord-path"
              d="M20 0 C28 42 12 62 20 82 C 27 112 13 140 20 165 S12 205 20 235"
              style="fill: none; stroke: #d0c6b6; stroke-width: 3.5; stroke-linecap: round; opacity: 1"
            ></path></svg
          ><span class="cord-bead"></span>
        </button>
      </div>
    </header>
