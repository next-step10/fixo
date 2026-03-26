<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta
    name="description"
    content="Learn about Fixo, a calm and user-friendly task website built around soft colors, dark mode, and simple daily organization."
  >
  <title>Fixo | About</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  >
  <link rel="stylesheet" href="styles.css">
</head>
<body data-page="about">
  <div class="page-shell">
    <header class="site-header">
      <a class="brand" href="index.php" aria-label="Fixo home">
        <span class="brand-mark">F</span>
        <span class="brand-text">Fixo</span>
      </a>

      <div class="header-actions">
        <nav class="site-nav" aria-label="Main navigation">
          <a href="index.php" data-i18n="nav.home">Home</a>
          <a href="<?= $user ? 'tasks.php' : 'login.php' ?>" data-i18n="nav.tasks">Tasks</a>
          <a href="about.php" data-i18n="nav.about">About</a>
        </nav>

        <?php if ($user): ?>
          <span class="user-chip"><?= e($user['name']) ?></span>
          <a class="button button-secondary header-button" href="tasks.php">Dashboard</a>
          <a class="button button-secondary header-button" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="button button-secondary header-button" href="login.php">Login</a>
          <a class="button button-primary header-button" href="register.php">Register</a>
        <?php endif; ?>

        <button class="theme-toggle" id="theme-toggle" type="button">Dark mode</button>

        <label class="language-switcher">
          <span class="sr-only" data-i18n="language.label">Select language</span>
          <select class="language-select" aria-label="Select language">
            <option value="en">English</option>
            <option value="ar">العربية</option>
            <option value="fr">Français</option>
          </select>
        </label>
      </div>
    </header>

    <main>
      <section class="page-intro reveal">
        <p class="eyebrow" data-i18n="about.eyebrow">About Fixo</p>
        <h1 class="page-title" data-i18n="about.title">A simple website made to organize tasks in a calm and comfortable way.</h1>
        <p class="intro-copy" data-i18n="about.lead">
          Fixo is designed for people who want a clean, professional place to manage tasks, stay focused, and feel motivated without confusion, pressure, or language barriers.
        </p>
      </section>

      <section class="about-grid reveal">
        <article class="info-card">
          <p class="eyebrow">01</p>
          <h3 data-i18n="about.card1Title">Simple by design</h3>
          <p data-i18n="about.card1Body">
            The layout removes distractions so users can focus on the next clear action instead of a complicated interface.
          </p>
        </article>

        <article class="info-card">
          <p class="eyebrow">02</p>
          <h3 data-i18n="about.card2Title">Accessible experience</h3>
          <p data-i18n="about.card2Body">
            Soft colors, readable spacing, dark mode, and clear actions make the website comfortable and accessible for everyone.
          </p>
        </article>

        <article class="info-card">
          <p class="eyebrow">03</p>
          <h3 data-i18n="about.card3Title">Multilingual support</h3>
          <p data-i18n="about.card3Body">
            English, Arabic, and French are available so more users can interact with the site naturally.
          </p>
        </article>

        <article class="info-card">
          <p class="eyebrow">04</p>
          <h3 data-i18n="about.card4Title">Built for daily use</h3>
          <p data-i18n="about.card4Body">
            Fixo encourages small repeated actions, focused sessions, and steady habits that grow into real achievements over time.
          </p>
        </article>
      </section>

      <section class="cta-band reveal">
        <div>
          <p class="eyebrow">Fixo</p>
          <h2 data-i18n="about.ctaTitle">Ready to take control of your time in a calmer way?</h2>
        </div>
        <a class="button button-primary" href="<?= $user ? 'tasks.php' : 'register.php' ?>" data-i18n="about.ctaButton">Go to task board</a>
      </section>
    </main>

    <footer class="site-footer">
      <div>
        <p class="eyebrow">Fixo</p>
        <h2 data-i18n="footer.title">Simple planning can turn daily actions into real achievements.</h2>
      </div>
      <a class="button button-secondary" href="index.php" data-i18n="nav.home">Home</a>
    </footer>
  </div>

  <script src="script.js"></script>
</body>
</html>
