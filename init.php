<?php
// ---------------------------------------------
// Secure Initialization File (init.php)
// Loads environment variables and connects DB
// ---------------------------------------------

// ✅ Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ✅ Load environment variables from .env file
 */
function loadEnv($path)
{
    if (!file_exists($path)) {
        error_log(".env file not found at $path");
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comment lines
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        // Parse key=value pairs
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// ✅ Load .env file (must be in the same folder as this file)
loadEnv(__DIR__ . '/.env');

// ✅ Fetch environment variables
$servername = getenv('DB_HOST');
$username   = getenv('DB_USER');
$password   = getenv('DB_PASS');
$database   = getenv('DB_NAME');

// ---------------------------------------------
// ✅ Database Connection
// ---------------------------------------------
$conn = new mysqli($servername, $username, $password, $database);

// ✅ Check connection and handle errors cleanly
if ($conn->connect_errno) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("<p style='color:red; text-align:center; font-weight:bold;'>⚠️ Database connection failed. Please try again later.</p>");
}

// ---------------------------------------------
// ✅ Flash Message Helper Functions
// ---------------------------------------------
if (!function_exists('set_flash')) {
    function set_flash($key, $message)
    {
        $_SESSION['flash'][$key] = $message;
    }
}

if (!function_exists('get_flash')) {
    function get_flash($key)
    {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]); // remove after displaying
            return $msg;
        }
        return null;
    }
}

// ---------------------------------------------
// ✅ Optional: Include helper file if exists
// ---------------------------------------------
$functions_file = __DIR__ . '/functions.php';
if (file_exists($functions_file)) {
    require_once $functions_file;
}
?>
