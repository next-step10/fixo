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
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['password_confirmation'] ?? '');

        if ($name === '' || mb_strlen($name) > 100) {
            $error = 'Please enter a valid name.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            $statement = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $statement->execute(['email' => $email]);

            if ($statement->fetch()) {
                $error = 'An account with that email already exists.';
            } else {
                $insert = db()->prepare(
                    'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
                );
                $insert->execute([
                    'name' => $name,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);

                login_user([
                    'id' => (int) db()->lastInsertId(),
                    'name' => $name,
                    'email' => $email,
                ]);

                redirect_to('tasks.php');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fixo | Register</title>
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
        <p class="eyebrow">Register</p>
        <h1 class="page-title">Create your private Fixo account.</h1>
        <p class="intro-copy">Save tasks securely, sign in anytime, and keep your planning personal and organized.</p>

        <?php if ($error !== ''): ?>
          <p class="auth-message auth-message-error"><?= e($error) ?></p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="register.php">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <label>
            <span>Name</span>
            <input type="text" name="name" required autocomplete="name">
          </label>
          <label>
            <span>Email</span>
            <input type="email" name="email" required autocomplete="email">
          </label>
          <label>
            <span>Password</span>
            <input type="password" name="password" required autocomplete="new-password">
          </label>
          <label>
            <span>Confirm password</span>
            <input type="password" name="password_confirmation" required autocomplete="new-password">
          </label>
          <button class="button button-primary" type="submit">Create account</button>
        </form>

        <p class="auth-links">Already have an account? <a href="login.php">Login here</a></p>
      </section>
    </main>
  </div>

  <script src="script.js"></script>
</body>
</html>
