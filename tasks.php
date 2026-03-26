<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

require_login();

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta
    name="description"
    content="Manage daily tasks in Fixo with a soft, eye-friendly task board, dark mode, and simple tools for focus and progress."
  >
  <title>Fixo | Tasks</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  >
  <link rel="stylesheet" href="styles.css">
</head>
<body data-page="tasks" data-authenticated="true">
  <div class="page-shell">
    <header class="site-header">
      <a class="brand" href="index.php" aria-label="Fixo home">
        <span class="brand-mark">F</span>
        <span class="brand-text">Fixo</span>
      </a>

      <div class="header-actions">
        <nav class="site-nav" aria-label="Main navigation">
          <a href="index.php" data-i18n="nav.home">Home</a>
          <a href="tasks.php" data-i18n="nav.tasks">Tasks</a>
          <a href="about.php" data-i18n="nav.about">About</a>
        </nav>

        <span class="user-chip"><?= e($user['name']) ?></span>
        <a class="button button-secondary header-button" href="logout.php">Logout</a>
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
        <p class="eyebrow" data-i18n="tasks.eyebrow">Daily task board</p>
        <h1 class="page-title" data-i18n="tasks.title">Stay organized, focused, and in control of your day.</h1>
        <p class="intro-copy" data-i18n="tasks.lead">
          Use this page to add tasks, mark them complete, and track progress in a simple way that helps you stay organized and move comfortably toward your goals.
        </p>
      </section>

      <section class="task-layout reveal">
        <article class="task-panel">
          <p class="task-meta" id="today-label" data-i18n="tasks.todayLabel">Today</p>
          <h2 data-localized-date="long">Thursday, March 26</h2>
          <p class="body-copy" data-i18n="tasks.panelBody">
            Your task list is saved in the browser so your progress stays available whenever you return.
          </p>

          <form class="task-form" id="task-form">
            <label class="sr-only" for="task-input" data-i18n="tasks.addButton">Add task</label>
            <input
              id="task-input"
              name="task"
              type="text"
              maxlength="100"
              data-i18n-placeholder="tasks.inputPlaceholder"
              placeholder="Add a task for today..."
            >
            <select id="task-category" aria-label="Task category">
              <option value="work" data-i18n="tasks.categoryWork">Work</option>
              <option value="study" data-i18n="tasks.categoryStudy">Study</option>
              <option value="personal" data-i18n="tasks.categoryPersonal">Personal</option>
            </select>
            <select id="task-priority" aria-label="Task priority">
              <option value="low" data-i18n="tasks.priorityLow">Low priority</option>
              <option value="medium" selected data-i18n="tasks.priorityMedium">Medium priority</option>
              <option value="high" data-i18n="tasks.priorityHigh">High priority</option>
            </select>
            <input id="task-reminder" name="reminder" type="datetime-local" aria-label="Task reminder">
            <button type="submit" data-i18n="tasks.addButton">Add task</button>
          </form>

          <div class="filter-row" aria-label="Task filters">
            <button class="filter-button is-active" type="button" data-filter="all" data-i18n="tasks.filterAll">All</button>
            <button class="filter-button" type="button" data-filter="active" data-i18n="tasks.filterActive">Active</button>
            <button class="filter-button" type="button" data-filter="done" data-i18n="tasks.filterDone">Completed</button>
            <select class="category-filter" id="category-filter" aria-label="Category filter">
              <option value="all" data-i18n="tasks.categoryAll">All categories</option>
              <option value="work" data-i18n="tasks.categoryWork">Work</option>
              <option value="study" data-i18n="tasks.categoryStudy">Study</option>
              <option value="personal" data-i18n="tasks.categoryPersonal">Personal</option>
            </select>
          </div>

          <ul class="task-list" id="task-list" aria-live="polite"></ul>
          <div class="task-empty" id="task-empty" data-i18n="tasks.empty" hidden>
            No tasks in this view yet. Add one small step to get started.
          </div>

          <div class="task-summary">
            <p class="body-copy" id="summary-text">0 of 0 tasks completed</p>
            <button class="clear-button" id="clear-completed" type="button" data-i18n="tasks.clearCompleted">
              Clear completed
            </button>
          </div>
        </article>

        <aside class="task-sidebar sidebar-stack">
          <div class="timer-card">
            <p class="task-meta" data-i18n="tasks.timerKicker">Focus timer</p>
            <h3 data-i18n="tasks.timerTitle">Make every minute count.</h3>
            <p class="support-copy" data-i18n="tasks.timerBody">
              Use the built-in timer to focus on one task for a set period and challenge yourself to finish with intention.
            </p>

            <div class="timer-display" id="timer-display" aria-live="polite">25:00</div>
            <p class="timer-status" id="timer-status" data-i18n="tasks.timerStatusReady">Ready to focus</p>

            <div class="timer-presets" aria-label="Timer presets">
              <button class="preset-button is-active" type="button" data-duration="25" data-i18n="tasks.timerPresetFocus">25 min focus</button>
              <button class="preset-button" type="button" data-duration="15" data-i18n="tasks.timerPresetQuick">15 min sprint</button>
              <button class="preset-button" type="button" data-duration="5" data-i18n="tasks.timerPresetBreak">5 min reset</button>
            </div>

            <div class="timer-actions">
              <button class="timer-button" id="timer-start" type="button" data-i18n="tasks.timerStart">Start</button>
              <button class="timer-button timer-button-secondary" id="timer-pause" type="button" data-i18n="tasks.timerPause">Pause</button>
              <button class="timer-button timer-button-secondary" id="timer-reset" type="button" data-i18n="tasks.timerReset">Reset</button>
            </div>
          </div>

          <div class="goals-card">
            <p class="task-meta" data-i18n="tasks.goalsKicker">Goals</p>
            <h3 data-i18n="tasks.goalsTitle">Track your daily and weekly goals.</h3>
            <div class="goal-fields">
              <label class="goal-field">
                <span data-i18n="tasks.dailyGoalLabel">Daily goal</span>
                <input id="daily-goal-input" type="number" min="1" max="50" value="3">
              </label>
              <label class="goal-field">
                <span data-i18n="tasks.weeklyGoalLabel">Weekly goal</span>
                <input id="weekly-goal-input" type="number" min="1" max="100" value="12">
              </label>
            </div>
            <div class="goal-progress">
              <p id="daily-goal-text">0 / 3</p>
              <div class="progress-bar" aria-hidden="true">
                <span id="daily-goal-bar"></span>
              </div>
            </div>
            <div class="goal-progress">
              <p id="weekly-goal-text">0 / 12</p>
              <div class="progress-bar" aria-hidden="true">
                <span id="weekly-goal-bar"></span>
              </div>
            </div>
          </div>

          <div class="stats-card">
            <p class="task-meta" data-i18n="tasks.statsKicker">Statistics</p>
            <h3 data-i18n="tasks.statsTitle">See your progress clearly.</h3>
            <div class="stats-grid">
              <article>
                <strong id="stat-total">0</strong>
                <span data-i18n="tasks.statsTotal">Total tasks</span>
              </article>
              <article>
                <strong id="stat-done">0</strong>
                <span data-i18n="tasks.statsDone">Completed</span>
              </article>
              <article>
                <strong id="stat-focus">0</strong>
                <span data-i18n="tasks.statsFocus">Focus sessions</span>
              </article>
              <article>
                <strong id="stat-reminders">0</strong>
                <span data-i18n="tasks.statsReminders">Open reminders</span>
              </article>
            </div>
          </div>

          <div class="quote-card">
            <p class="task-meta" data-i18n="tasks.quoteKicker">Motivation</p>
            <h3 data-i18n="tasks.quoteTitle">Stay encouraged while you work.</h3>
            <blockquote id="quote-text">Small steps every day lead to big changes.</blockquote>
            <button class="timer-button timer-button-secondary" id="quote-refresh" type="button" data-i18n="tasks.quoteRefresh">New quote</button>
          </div>

          <div class="progress-card">
            <p class="task-meta" data-i18n="tasks.progressLabel">Completion</p>
            <p class="progress-value" id="progress-value">0%</p>
            <div class="progress-bar" aria-hidden="true">
              <span id="progress-bar-fill"></span>
            </div>
            <p class="support-copy" data-i18n="tasks.progressSupport">Keep moving one task at a time.</p>
          </div>

          <div class="support-card">
            <p class="task-meta">Fixo</p>
            <h3 data-i18n="tasks.focusTitle">A gentle workflow</h3>
            <p class="support-copy" data-i18n="tasks.focusBody">
              Capture what matters, stay focused, and turn small daily actions into visible progress.
            </p>
          </div>

          <div class="language-card">
            <p class="task-meta" data-i18n="home.section2Eyebrow">Translation ready</p>
            <h3 data-i18n="tasks.languageTitle">Easy for more people</h3>
            <p class="support-copy" data-i18n="tasks.languageBody">
              Switch languages whenever needed and keep the same smooth, calm, and accessible experience.
            </p>
          </div>
        </aside>
      </section>
    </main>

    <footer class="site-footer">
      <div>
        <p class="eyebrow">Fixo</p>
        <h2 data-i18n="footer.title">Simple planning can turn daily actions into real achievements.</h2>
      </div>
      <a class="button button-secondary" href="about.php" data-i18n="nav.about">About</a>
    </footer>
  </div>

  <script>
    window.FIXO_APP = {
      authenticated: true,
      tasksApi: 'api/tasks.php',
      csrf: '<?= e(csrf_token()) ?>',
      currentUser: <?= json_encode($user, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    };
  </script>
  <script src="script.js"></script>
</body>
</html>
