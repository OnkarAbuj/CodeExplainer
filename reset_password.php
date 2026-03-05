<?php
session_start();
include("db/config.php");

$message = "";

// Check if email session exists
if (!isset($_SESSION['reset_email'])) {
    $message = "Session expired. Please request OTP again.";
} else {
    $email = $_SESSION['reset_email'];

    if (isset($_POST['reset_password'])) {
        $otp = trim($_POST['otp']);
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        if ($new_pass !== $confirm_pass) {
            $message = "❌ Passwords do not match.";
        } else {
            // Get user ID
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $res = $stmt->get_result();
            $user = $res->fetch_assoc();
            $user_id = $user['id'];

            // Fetch latest OTP
            $stmt2 = $conn->prepare("SELECT otp_hash, expires_at FROM password_resets WHERE user_id = ? ORDER BY id DESC LIMIT 1");
            $stmt2->bind_param("i", $user_id);
            $stmt2->execute();
            $res2 = $stmt2->get_result();

            if ($row = $res2->fetch_assoc()) {
                if (new DateTime() > new DateTime($row['expires_at'])) {
                    $message = "❌ OTP expired. Please request again.";
                } elseif (password_verify($otp, $row['otp_hash'])) {
                    // Update new password
                    $new_pass_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                    $stmt3 = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt3->bind_param("si", $new_pass_hash, $user_id);
                    $stmt3->execute();

                    // Clear session
                    unset($_SESSION['reset_email']);
                    $message = "✅ Password changed successfully. You can now <a href='login.php'>login</a>.";
                } else {
                    $message = "❌ Invalid OTP.";
                }
            } else {
                $message = "❌ No OTP found. Please request again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        body { font-family: Arial; background:#cce6ff; display:flex; justify-content:center; align-items:center; height:100vh; }
        .box { background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.15); width:380px; text-align:center; }
        .box h2 { margin-bottom: 20px; }
        .box label { display:block; text-align:left; margin:8px 0 4px; font-weight:bold; }
        input, button { width:100%; padding:10px; margin:5px 0 15px; border-radius:6px; border:1px solid #ccc; }
        button { background:#007bff; color:white; border:none; font-weight:bold; cursor:pointer; }
        button:hover { background:#0056b3; }
        .msg { margin-top:15px; font-weight:bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Reset Your Password</h2>
        <form method="POST">
            <label>Enter OTP</label>
            <input type="text" name="otp" placeholder="Enter OTP sent to your email" required>

            <label>New Password</label>
            <input type="password" name="new_password" placeholder="Enter new password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Re-enter new password" required>

            <button type="submit" name="reset_password">Update Password</button>
        </form>
        <p class="msg"><?php echo $message; ?></p>
    </div>
</body>
</html>
