<?php
include("db/config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "<p class='success'>✅ Signup successful! <a href='login.php'>Login here</a>.</p>";
    } else {
        $message = "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup - Code Explainer</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Background Image */
    body {
      background: url("http://localhost/CodeExplainer/bgimage.png") no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    /* Dark overlay */
    .overlay {
      background: rgba(0, 0, 0, 0.55);
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    /* Project Title */
    .title {
      color: #f1faee;
      font-size: 38px;
      margin-bottom: 25px;
      text-align: center;
      font-weight: bold;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.8);
    }

    /* Form Box */
    .form-box {
      background: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 14px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      width: 360px;
      text-align: center;
    }

    .form-box h2 {
      margin-bottom: 20px;
      color: #1d3557;
      font-size: 22px;
    }

    /* Inputs */
    .form-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #bbb;
      border-radius: 8px;
      font-size: 14px;
      outline: none;
    }

    /* Button */
    .form-box button {
      width: 100%;
      padding: 12px;
      background: #1d3557;
      color: #fff;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    .form-box button:hover {
      background: #457b9d;
    }

    /* Links */
    .login-link {
      margin-top: 15px;
    }

    .login-link a {
      color: #1d3557;
      text-decoration: none;
      font-weight: bold;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    /* Messages */
    .success {
      color: green;
      margin-top: 12px;
    }

    .error {
      color: red;
      margin-top: 12px;
    }
  </style>
</head>
<body>
  <div class="overlay">
    <h1 class="title">Code Explainer</h1>
    <div class="form-box">
      <h2>Create Your Account</h2>
      <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Signup</button>
      </form>
      <?php echo $message; ?>
      <p class="login-link">Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </div>
</body>
</html>
