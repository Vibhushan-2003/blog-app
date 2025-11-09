<?php
require_once __DIR__ . '/init.php';

$message = "";

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Find user by token and check expiry
    $stmt = $conn->prepare("SELECT id, reset_expiry FROM user WHERE reset_token=?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $reset_expiry);
        $stmt->fetch();
        $stmt->close();

        // check expiry if present
        if (!empty($reset_expiry) && strtotime($reset_expiry) < time()) {
            $message = "The token has expired.";
        } else {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $new_password = password_hash($_POST["password"], PASSWORD_DEFAULT);
                $up = $conn->prepare("UPDATE user SET password=?, reset_token=NULL, reset_expiry=NULL WHERE id=?");
                $up->bind_param("si", $new_password, $user_id);
                if ($up->execute()) {
                    $message = "Password reset successful! <a href='login.php'>Login here</a>";
                } else {
                    $message = "Error updating password.";
                }
                $up->close();
            }
        }
    } else {
        $message = "Invalid or expired token.";
        $stmt->close();
    }
} else {
    $message = "Invalid request.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Reset Password</h2>
        <?php if (empty($message)) { ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Enter new password" required>
            <button type="submit">Reset Password</button>
        </form>
        <?php } ?>
        <p style="color: green;"><?php echo $message; ?></p>
    </div>
</body>
</html>
