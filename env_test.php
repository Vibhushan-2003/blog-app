<?php
require_once 'init.php';
echo "<h2 style='color:green;'>✅ ENV loaded successfully</h2>";
echo "Host: " . getenv('DB_HOST') . "<br>";
echo "User: " . getenv('DB_USER') . "<br>";
echo "Database: " . getenv('DB_NAME') . "<br>";
?>
