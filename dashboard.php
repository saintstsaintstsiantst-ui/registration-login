<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
startSecureSession();

// Route anyone without a valid session straight back to login.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Auth Demo</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="page">
  <div class="access-card">
    <div class="access-strip">
      <span>AUTH.SESSION // ACTIVE</span>
      <span class="status-dot" aria-hidden="true"></span>
    </div>
    <div class="card-body">
      <p class="eyebrow">Access granted</p>
      <h1>Welcome, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="lede">You're signed in. This page is only reachable with a valid server-side session — reload it after logging out and you'll be bounced back to the login page.</p>
      <a class="btn btn-primary" href="logout.php" style="text-decoration:none; text-align:center;">Log out</a>
    </div>
  </div>
</main>
</body>
</html>
