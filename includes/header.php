<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not logged in (skip for login/signup/forgot/reset pages)
$public_pages = ['login.php', 'signup.php', 'forgot_password.php', 'reset_password.php', 'verify_otp.php'];
$current_page = basename($_SERVER['PHP_SELF']);
if (!in_array($current_page, $public_pages) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Code Explainer — GravityWrite</title>

  <!-- Common Styles -->
  <link rel="stylesheet" href="assets/css/style.css" />

  <!-- Highlight.js for code formatting (used in explain.php & index.php) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/default.min.css">
</head>
<body>
<header>
  <div class="logo">
    <img src="https://img.icons8.com/ios-filled/40/4a73f3/source-code.png" 
         alt="logo" style="height:26px;margin-right:8px"/>
    <span>GravityWrite</span>
  </div>
  <nav>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="index.php">Home</a>
      <a href="explain.php">Explain Code</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="signup.php">Signup</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
