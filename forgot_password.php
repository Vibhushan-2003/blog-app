<?php
require_once __DIR__ . '/init.php';

$message = "";

// Toggle this to false in production; real apps should email the link instead of printing it.
$debug_show_link = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? '');

    // Prepared statement to find user
    $stmt = $conn->prepare("SELECT id FROM user WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id);
        $stmt->fetch();
        $stmt->close();

        // Generate token and expiry (1 hour)
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', time() + 3600);

        // Save token and expiry (make sure user table has reset_token and reset_expiry columns)
        $up = $conn->prepare("UPDATE user SET reset_token=?, reset_expiry=? WHERE id=?");
        $up->bind_param("ssi", $token, $expiry, $user_id);
        $up->execute();
        $up->close();

        $reset_link = "http://vishatalks.lovestoblogs.com/reset_password.php?token=" . urlencode($token);

        if ($debug_show_link) {
            $message = "Password reset link (dev): <a href='" . htmlspecialchars($reset_link) . "'>" . htmlspecialchars($reset_link) . "</a>";
        } else {
            $message = "If an account with that email exists, a reset link has been sent.";
            // TODO: send $reset_link by email using a proper mailer
        }
    } else {
        // Don't reveal user existence
        $message = "If an account with that email exists, a reset link has been sent.";
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Forgot Password</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit">Send Reset Link</button>
        </form>
        <p style="color: red;"><?php echo $message; ?></p>
    </div>
</body>
</html>
