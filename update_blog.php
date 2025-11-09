<?php
require_once __DIR__ . '/init.php';
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic validation / cast
    $blog_id = isset($_POST["blog_id"]) ? intval($_POST["blog_id"]) : 0;
    $title = isset($_POST["title"]) ? trim($_POST["title"]) : '';
    $content = isset($_POST["content"]) ? trim($_POST["content"]) : '';

    // Optional CSRF check (if form provided a token)
    if (isset($_POST['csrf_token']) && isset($_SESSION['csrf_token'])) {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            http_response_code(400);
            echo "Invalid CSRF token.";
            exit();
        }
    }

    // Use shared $conn from inc/init.php
    $stmt = $conn->prepare("UPDATE blogPost SET title=?, content=? WHERE id=? AND user_id=?");
    if (!$stmt) {
        echo "Prepare failed: " . $conn->error;
        exit();
    }

    $stmt->bind_param("ssii", $title, $content, $blog_id, $_SESSION['user_id']);
    if ($stmt->execute()) {
        set_flash('success', "Blog updated successfully!");
        $stmt->close();
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
