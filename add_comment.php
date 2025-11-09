<?php
require_once __DIR__ . '/init.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // Invalid token - do not add comment
        header("Location: single-blog.php?id=" . intval($_POST['blog_id'] ?? 0));
        exit();
    }
    $blog_id = intval($_POST['blog_id']);
    $comment = trim($_POST['comment']);
    $user_id = $_SESSION['user_id'];

    if ($comment) {
        $stmt = $conn->prepare("INSERT INTO comments (blog_id, user_id, comment) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iis", $blog_id, $user_id, $comment);
            $stmt->execute();
            $stmt->close();
        } else {
            set_flash('error', 'Unable to save comment: ' . $conn->error);
        }
    }
    header("Location: single-blog.php?id=$blog_id");
}
?>
