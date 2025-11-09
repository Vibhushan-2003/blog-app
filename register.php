<?php
// Do NOT call session_start() here if init.php does it
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/init.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = password_hash($_POST["password"] ?? '', PASSWORD_DEFAULT);

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM user WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Set a flash error and redirect back to the form
        set_flash('error', "Email already registered.");
        $stmt->close();
        header("Location: register.php");
        exit();
    }

    $stmt->close();
    $stmt = $conn->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
        if ($stmt->execute()) {
                set_flash('success', "Registration successful! Please log in.");
                $stmt->close();
                header("Location: login.php");
                exit();
        } else {
                set_flash('error', 'Error: ' . htmlspecialchars($stmt->error));
                $stmt->close();
                header('Location: register.php');
                exit();
        }
}
// $conn is provided by inc/init.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>body{padding:20px}</style>
</head>
<body>
    <?php if ($m = get_flash('success')): ?><div class="flash flash-success"><?php echo $m; ?></div><?php endif; ?>
    <?php if ($m = get_flash('error')): ?><div class="flash flash-error"><?php echo $m; ?></div><?php endif; ?>

    <form action="register.php" method="POST">
        <h2 style="text-align:center; margin-bottom:15px;">Register</h2>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter your username" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <button type="submit">Register</button>
        <p style="margin-top:12px; text-align:center;"><a href="login.php">Already have an account? Login</a></p>
    </form>
</body>
</html>
