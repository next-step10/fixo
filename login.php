<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

require_guest();

$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $token = $_POST['csrf_token'] ?? null;

    if (!verify_csrf(is_string($token) ? $token : null)) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $statement = db()->prepare('SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            $error = 'Invalid email or password.';
        } else {
            login_user($user);
            redirect_to('tasks.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fixo | Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  >
  <link rel="stylesheet" href="styles.css">
</head>
<body data-page="auth">
  <div class="page-shell auth-shell">
    <header class="site-header">
      <a class="brand" href="index.php" aria-label="Fixo home">
        <span class="brand-mark">F</span>
        <span class="brand-text">Fixo</span>
      </a>
      <div class="header-actions">
        <nav class="site-nav" aria-label="Main navigation">
          <a href="index.php">Home</a>
          <a href="about.php">About</a>
        </nav>
        <button class="theme-toggle" id="theme-toggle" type="button">Dark mode</button>
        <label class="language-switcher">
          <span class="sr-only">Select language</span>
          <select class="language-select" aria-label="Select language">
            <option value="en">English</option>
            <option value="ar">العربية</option>
            <option value="fr">Français</option>
          </select>
        </label>
      </div>
    </header>

    <main class="auth-grid">
      <section class="auth-card">
        <p class="eyebrow">Login</p>
        <h1 class="page-title">Welcome back to Fixo.</h1>
        <p class="intro-copy">Sign in to access your private task board and continue where you left off.</p>

        <?php if ($error !== ''): ?>
          <p class="auth-message auth-message-error"><?= e($error) ?></p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="login.php">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <label>
            <span>Email</span>
            <input type="email" name="email" required autocomplete="email">
          </label>
          <label>
            <span>Password</span>
            <input type="password" name="password" required autocomplete="current-password">
          </label>
          <button class="button button-primary" type="submit">Login</button>
        </form>

        <p class="auth-links">No account yet? <a href="register.php">Create one</a></p>
      </section>
    </main>
  </div>

  <script src="script.js"></script>
</body>
</html>
