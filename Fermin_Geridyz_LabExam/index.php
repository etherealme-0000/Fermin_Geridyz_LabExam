<?php
require 'config.php';
if (isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }

$errors = [];
$email = '';
$success = flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') $errors['email'] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';

    if ($password === '') $errors['password'] = 'Password is required.';

    if (!$errors) {
        $user = find_user($email);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['name' => $user['name'], 'email' => $user['email']];
            header('Location: dashboard.php');
            exit;
        }
        $errors['general'] = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in | CaseFlow</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="stage">
  <section class="panel">
    <div class="brand"><?= logo_html() ?></div>

    <div class="form-side">
      <h1>WELCOME BACK</h1>
      <p class="sub">Please login to your account</p>

      <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
      <?php if (isset($errors['general'])): ?><div class="alert error"><?= e($errors['general']) ?></div><?php endif; ?>

      <form method="post" novalidate data-validate="login">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="username@gmail.com" value="<?= e($email) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
        <small class="msg"><?= e($errors['email'] ?? '') ?></small>

        <label for="password">Password</label>
        <div class="pw">
          <input type="password" id="password" name="password" placeholder="Password" class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
          <button type="button" class="eye" data-toggle="password" aria-label="Show password">&#128065;</button>
        </div>
        <small class="msg"><?= e($errors['password'] ?? '') ?></small>

        <div class="row">
          <label class="check"><input type="checkbox" name="remember"> Remember me</label>
          <a href="#" class="link">Forgot Password?</a>
        </div>

        <button type="submit" class="btn">Sign in</button>
      </form>

      <p class="alt">Don't have an account yet? <a href="register.php"><strong>Register for free</strong></a></p>
      <p class="foot">2026 CaseFlow. All rights reserved.</p>
    </div>
  </section>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>