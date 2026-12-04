<?php
require 'config.php';
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard | CaseFlow</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="stage">
  <section class="panel">
    <div class="brand"><?= logo_html() ?></div>
    <div class="form-side">
      <h1>HELLO, <?= e(strtoupper(explode(' ', $user['name'])[0])) ?></h1>
      <p class="sub">You are signed in as <?= e($user['email']) ?></p>
      <div class="alert success">Login successful. Welcome to CaseFlow.</div>
      <a href="logout.php" class="btn btn-link">Sign out</a>
      <p class="foot">2026 CaseFlow. All rights reserved.</p>
    </div>
  </section>
</main>
</body>
</html>