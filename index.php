<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CodeExplainer</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: url('bgimage.png') center/cover no-repeat fixed;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: #fff;
    }

    header {
      background: rgba(0, 32, 64, 0.8);
      color: #fff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      backdrop-filter: blur(8px);
      z-index: 100;
    }

    .logo {
      font-size: 26px;
      font-weight: bold;
      letter-spacing: 1px;
      color: #00b4d8;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 20px;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #00b4d8;
    }

    .hero {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      text-align: center;
      padding: 0 20px;
    }

    .overlay {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.40);
      backdrop-filter: blur(1px);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
      background: rgba(255, 255, 255, 0.1);
      padding: 40px;
      border-radius: 15px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    }

    .hero-content h1 {
      font-size: 48px;
      margin-bottom: 20px;
      color: #ffffff;
    }

    .hero-content p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #dce3f0;
    }

    .hero-content a {
      background-color: #0078D7;
      color: white;
      padding: 14px 30px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .hero-content a:hover {
      background-color: #005a9e;
    }

    footer {
      text-align: center;
      background: rgba(255, 255, 255, 0.1);
      color: #e0e0e0;
      padding: 15px;
      font-size: 14px;
      backdrop-filter: blur(8px);
    }

    /* Responsive Navbar */
    @media (max-width: 768px) {
      header {
        flex-wrap: wrap;
      }

      nav {
        width: 100%;
        margin-top: 10px;
        display: flex;
        justify-content: center;
      }

      nav a {
        margin: 0 10px;
      }

      .hero-content h1 {
        font-size: 36px;
      }

      .hero-content p {
        font-size: 16px;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">CodeExplainer</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="login.php">Login</a>
    <a href="signup.php">Register</a>
  </nav>
</header>

<section class="hero">
  <div class="overlay"></div>
  <div class="hero-content">
    <h1>Welcome to CodeExplainer</h1>
    <p>Understand your code like never before — paste, explain, and learn with AI-powered insights.</p>
    <a href="signup.php">Get Started</a>
  </div>
</section>

<footer>
  &copy; <?php echo date("Y"); ?> CodeExplainer. All rights reserved.
</footer>

</body>
</html>
