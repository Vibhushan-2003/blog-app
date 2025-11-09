<?php
require_once __DIR__ . '/init.php';
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blog_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    // CSRF check
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        set_flash('error', 'Invalid CSRF token.');
        header('Location: index.php');
        exit();
    }

    $user_id = $_SESSION['user_id'];

    // First, verify the blog post exists and belongs to the user
    $check_stmt = $conn->prepare("SELECT id FROM blogpost WHERE id=? AND user_id=?");
    $check_stmt->bind_param("ii", $blog_id, $user_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows === 0) {
        $check_stmt->close();
        set_flash('error', 'Blog post not found or you do not have permission to delete it.');
        header('Location: index.php');
        exit();
    }
    $check_stmt->close();

    // Start transaction
    $conn->begin_transaction();

    try {
        // First, delete all comments associated with this blog post
        $delete_comments_stmt = $conn->prepare("DELETE FROM comments WHERE blog_id=?");
        $delete_comments_stmt->bind_param("i", $blog_id);
        $delete_comments_stmt->execute();
        $delete_comments_stmt->close();

        // Also delete any user reactions if the table exists
        try {
            $delete_reactions_stmt = $conn->prepare("DELETE FROM user_reactions WHERE blog_id=?");
            if ($delete_reactions_stmt) {
                $delete_reactions_stmt->bind_param("i", $blog_id);
                $delete_reactions_stmt->execute();
                $delete_reactions_stmt->close();
            }
        } catch (Exception $e) {
            // Table might not exist, ignore this error
        }

        // Now delete the blog post
        $delete_blog_stmt = $conn->prepare("DELETE FROM blogpost WHERE id=? AND user_id=?");
        $delete_blog_stmt->bind_param("ii", $blog_id, $user_id);
        $delete_blog_stmt->execute();
        
        if ($delete_blog_stmt->affected_rows > 0) {
            // Commit transaction
            $conn->commit();
            $delete_blog_stmt->close();
            set_flash('success', "Blog deleted successfully!");
            header("Location: index.php");
            exit();
        } else {
            throw new Exception("Failed to delete blog post.");
        }
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        set_flash('error', 'Error deleting blog post: ' . $e->getMessage());
        header('Location: index.php');
        exit();
    }
}
?>
