<?php
require 'config.php';
if (isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '') $errors['name'] = 'Full name is required.';
    elseif (!preg_match("/^[\p{L} .'-]{2,60}$/u", $name)) $errors['name'] = 'Use letters only (2-60 characters).';

    if ($email === '') $errors['email'] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    elseif (find_user($email)) $errors['email'] = 'This email is already registered.';

    if ($password === '') $errors['password'] = 'Password is required.';
    elseif (strlen($password) < 8) $errors['password'] = 'Use at least 8 characters.';
    elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password))
        $errors['password'] = 'Include at least one letter and one number.';

    if ($confirm === '') $errors['confirm'] = 'Please confirm your password.';
    elseif ($password !== $confirm) $errors['confirm'] = 'Passwords do not match.';

    if (!$errors) {
        $users = load_users();
        $users[] = [
            'name' => $name,
            'email' => strtolower($email),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created' => date('c'),
        ];
        save_users($users);
        flash('Account created. You can sign in now.');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register | CaseFlow</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="stage">
  <section class="panel">
    <div class="brand"><?= logo_html() ?></div>

    <div class="form-side">
      <h1>CREATE ACCOUNT</h1>
      <p class="sub">Register to start managing your cases</p>

      <form method="post" novalidate data-validate="register">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" value="<?= e($name) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
        <small class="msg"><?= e($errors['name'] ?? '') ?></small>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="username@gmail.com" value="<?= e($email) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
        <small class="msg"><?= e($errors['email'] ?? '') ?></small>

        <label for="password">Password</label>
        <div class="pw">
          <input type="password" id="password" name="password" placeholder="At least 8 characters" class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
          <button type="button" class="eye" data-toggle="password" aria-label="Show password">&#128065;</button>
        </div>
        <small class="msg"><?= e($errors['password'] ?? '') ?></small>

        <label for="confirm">Confirm password</label>
        <div class="pw">
          <input type="password" id="confirm" name="confirm" placeholder="Repeat password" class="<?= isset($errors['confirm']) ? 'invalid' : '' ?>">
          <button type="button" class="eye" data-toggle="confirm" aria-label="Show password">&#128065;</button>
        </div>
        <small class="msg"><?= e($errors['confirm'] ?? '') ?></small>

        <button type="submit" class="btn">Create account</button>
      </form>

      <p class="alt">Already have an account? <a href="index.php"><strong>Sign in</strong></a></p>
      <p class="foot">2026 CaseFlow. All rights reserved.</p>
    </div>
  </section>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>