<?php
session_start();
include("db/config.php");
require 'vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if (isset($_POST['send_otp'])) {
    $email = trim($_POST['email']);

    // Check if user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $user_id = $row['id'];

        // Generate OTP
        $otp = random_int(100000, 999999);
        $otp_hash = password_hash($otp, PASSWORD_DEFAULT);
        $expires_at = date('Y-m-d H:i:s', time() + 600); // 10 minutes

        // Store OTP
        $stmt2 = $conn->prepare("INSERT INTO password_resets (user_id, otp_hash, expires_at) VALUES (?, ?, ?)");
        $stmt2->bind_param("iss", $user_id, $otp_hash, $expires_at);
        $stmt2->execute();

        // Send OTP via PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'codeexplainer51@gmail.com'; // your Gmail
            $mail->Password = 'cwqs pkii zadn nigl';       // your App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('codeexplainer51@gmail.com', 'Code Explainer');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body = "Your OTP is <b>$otp</b>. It will expire in 10 minutes.";

            $mail->send();

            $_SESSION['reset_email'] = $email;
            $message = "✅ OTP has been sent to your email.";
            header("Location: reset_password.php"); // redirect to OTP page
            exit;

        } catch (Exception $e) {
            $message = "❌ Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $message = "✅ If this email exists, an OTP has been sent.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body { font-family: Arial; background:#f0f8ff; display:flex; justify-content:center; align-items:center; height:100vh; }
        .box { background:#fff; padding:25px 30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:350px; text-align:center; }
        input, button { width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc; }
        button { background:#4da6ff; color:white; border:none; font-weight:bold; cursor:pointer; }
        button:hover { background:#1a8cff; }
        .msg { margin-top:10px; font-weight:bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Forgot Password</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Enter registered email" required>
            <button type="submit" name="send_otp">Send OTP</button>
        </form>
        <p class="msg"><?php echo $message; ?></p>
    </div>
</body>
</html>
