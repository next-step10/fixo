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
    content="Fixo is a calm task website with soft colors, dark mode, and a simple experience that helps people stay organized and focused."
  >
  <title>Fixo | Home</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  >
  <link rel="stylesheet" href="styles.css">
</head>
<body data-page="home">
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
      <section class="hero-section reveal">
        <div class="hero-copy">
          <p class="eyebrow" data-i18n="home.eyebrow">Organize your day with ease</p>
          <h1 data-i18n="home.title">A calm task website with soft colors and clear focus.</h1>
          <p class="lead" data-i18n="home.lead">
            Fixo helps people organize daily tasks easily through a clean layout, soft eye-friendly colors, dark mode, and a smooth experience that feels simple from the first click.
          </p>

          <div class="hero-actions">
            <a class="button button-primary" href="<?= $user ? 'tasks.php' : 'register.php' ?>" data-i18n="home.primaryCta">Start managing tasks</a>
            <a class="button button-secondary" href="about.php" data-i18n="home.secondaryCta">Learn more</a>
          </div>

          <div class="mini-stats">
            <article class="soft-card">
              <strong data-i18n="home.stat1Title">Simple workflow</strong>
              <span data-i18n="home.stat1Body">Manage tasks, stay focused, and track progress without confusion.</span>
            </article>
            <article class="soft-card">
              <strong data-i18n="home.stat2Title">Eye-friendly design</strong>
              <span data-i18n="home.stat2Body">Soft colors, minimal screens, and relaxing spacing keep the experience calm and comfortable.</span>
            </article>
            <article class="soft-card">
              <strong data-i18n="home.stat3Title">Dark mode and language support</strong>
              <span data-i18n="home.stat3Body">Switch between light and dark mode and change language whenever needed.</span>
            </article>
          </div>
        </div>

        <div class="showcase-card soft-panel">
          <p class="panel-kicker" data-i18n="home.previewKicker">Today's overview</p>
          <h2 class="panel-title" data-localized-date="long">Thursday, March 26</h2>
          <p class="panel-copy" data-i18n="home.previewCopy">
            Keep your list clear, your priorities visible, and your time under control throughout the day.
          </p>

          <div class="preview-list">
            <div class="preview-item preview-item-done">
              <span class="preview-check">&#10003;</span>
              <div>
                <strong data-i18n="home.previewTask1Title">Plan the morning</strong>
                <p data-i18n="home.previewTask1Body">Choose the most important task before starting.</p>
              </div>
            </div>
            <div class="preview-item">
              <span class="preview-check">&bull;</span>
              <div>
                <strong data-i18n="home.previewTask2Title">Focus on one task</strong>
                <p data-i18n="home.previewTask2Body">Stay present, avoid confusion, and complete one meaningful step.</p>
              </div>
            </div>
            <div class="preview-item">
              <span class="preview-check">&bull;</span>
              <div>
                <strong data-i18n="home.previewTask3Title">Close the day well</strong>
                <p data-i18n="home.previewTask3Body">Track progress and turn small actions into real achievements.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-grid reveal">
        <article class="soft-panel">
          <p class="eyebrow" data-i18n="home.section1Eyebrow">Why Fixo</p>
          <h2 data-i18n="home.section1Title">Built for everyone, even first-time users.</h2>
          <p class="body-copy" data-i18n="home.section1Body">
            The interface stays clean, welcoming, and distraction-free so anyone can use Fixo comfortably without confusion.
          </p>
        </article>

        <article class="soft-panel">
          <p class="eyebrow" data-i18n="home.section2Eyebrow">Translation ready</p>
          <h2 data-i18n="home.section2Title">Language should never be a barrier.</h2>
          <p class="body-copy" data-i18n="home.section2Body">
            Users can switch smoothly between English, Arabic, and French, with right-to-left support that keeps Arabic natural and easy to read.
          </p>
        </article>
      </section>

      <section class="feature-strip reveal">
        <article class="feature-box soft-card">
          <p class="feature-number">01</p>
          <h3 data-i18n="home.feature1Title">Clean task entry</h3>
          <p data-i18n="home.feature1Body">A simple form helps users add tasks in seconds and start quickly.</p>
        </article>
        <article class="feature-box soft-card">
          <p class="feature-number">02</p>
          <h3 data-i18n="home.feature2Title">Built-in timer</h3>
          <p data-i18n="home.feature2Body">Focus for a set period, track productive sessions, and make every minute count.</p>
        </article>
        <article class="feature-box soft-card">
          <p class="feature-number">03</p>
          <h3 data-i18n="home.feature3Title">Comfortable design</h3>
          <p data-i18n="home.feature3Body">Every screen is designed to feel calm, professional, accessible, and easy on the eyes.</p>
        </article>
      </section>
    </main>

    <footer class="site-footer">
      <div>
        <p class="eyebrow">Fixo</p>
        <h2 data-i18n="footer.title">Simple planning can turn daily actions into real achievements.</h2>
      </div>
      <a class="button button-secondary" href="<?= $user ? 'tasks.php' : 'login.php' ?>" data-i18n="footer.cta">Open task board</a>
    </footer>
  </div>

  <script src="script.js"></script>
</body>
</html>
