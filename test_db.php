<?php
// Simple DB test: includes inc/init.php to verify the connection and list tables
require_once __DIR__ . '/inc/init.php';

if (!isset($conn) || !$conn) {
    echo "No DB connection available.\n";
    exit(1);
}

echo "Connected to DB 'blog_app' successfully.\n";
$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "Tables:\n";
    while ($row = $result->fetch_array()) {
        echo " - " . $row[0] . "\n";
    }
} else {
    echo "Failed to list tables: " . $conn->error . "\n";
}
