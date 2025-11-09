<?php
// Display errors for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Database connection
require_once __DIR__ . '/init.php';

// --------------------
// Flash message functions
// --------------------
function set_flash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function get_flash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]); // remove after displaying
        return $msg;
    }
    return null;
}

// --------------------
// Handle login POST
// --------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT id, username, password FROM user WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id, $username, $hashed_password);
    $stmt->fetch();
    $stmt->close();

    if ($id && password_verify($password, $hashed_password)) {
        // Prevent session fixation
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;

        // Optional Remember-me (simple cookie)
        if (!empty($_POST['remember'])) {
            setcookie("remember_user", $id, time() + (30 * 24 * 60 * 60), "/"); // 30 days
        }

        header("Location: index.php");
        exit();
    } else {
        set_flash('error', 'Invalid email or password.');
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>body{padding:20px; font-family: Arial, sans-serif;}</style>
</head>
<body>

<?php if ($m = get_flash('success')): ?>
    <div class="flash flash-success"><?php echo $m; ?></div>
<?php endif; ?>

<?php if ($m = get_flash('error')): ?>
    <div class="flash flash-error"><?php echo $m; ?></div>
<?php endif; ?>

<form action="login.php" method="POST">
    <h2 style="text-align:center; margin-bottom:15px;">Login</h2>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Enter your email" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" required>

    <label style="display:inline-block; margin-top:10px;">
        <input type="checkbox" name="remember" value="1"> Remember me
    </label>

    <button type="submit" style="display:block; margin-top:10px;">Login</button>

    <p class="text-center" style="margin-top:10px;">
        <a href="forgot_password.php">Forgot Password?</a>
    </p>
    <p style="margin-top:12px; text-align:center;">
        <a href="register.php">Don't have an account? Register</a>
    </p>
</form>

</body>
</html>
