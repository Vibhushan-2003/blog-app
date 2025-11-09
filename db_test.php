<?php
require_once 'init.php';
if ($conn) {
    echo "<h2 style='color:green;'>✅ Database connected successfully!</h2>";
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
        echo "• " . htmlspecialchars($row[0]) . "<br>";
    }
} else {
    echo "<h2 style='color:red;'>❌ Connection failed!</h2>";
}
?>
