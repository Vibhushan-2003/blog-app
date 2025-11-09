<?php
require_once __DIR__ . '/init.php';
if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
}

$blog_id = $_GET['id'] ?? null;
$title = "";
$content = "";

if ($_SERVER["REQUEST_METHOD"] == "GET" && $blog_id) {
        $stmt = $conn->prepare("SELECT title, content FROM blogpost WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $blog_id, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->bind_result($title, $content);
        $stmt->fetch();
        $stmt->close();

        if (!$title) {
                echo "Blog not found or permission denied.";
                exit();
        }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // CSRF check
        if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                echo "Invalid CSRF token.";
                exit();
        }

        $blog_id = isset($_POST["blog_id"]) ? intval($_POST["blog_id"]) : 0;
        $title = trim($_POST["title"] ?? '');
        $content = trim($_POST["content"] ?? '');

        $stmt = $conn->prepare("UPDATE blogpost SET title=?, content=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssii", $title, $content, $blog_id, $_SESSION['user_id']);
        if ($stmt->execute()) {
                set_flash('success', "Blog updated successfully!");
                header("Location: index.php");
                exit();
        } else {
                echo "Error: " . $stmt->error;
        }
        $stmt->close();
}
// connection managed by inc/init.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VishaTalks - Edit Post</title>
    <link rel="stylesheet" href="css/styles.css">
    <!-- SimpleMDE Markdown Editor -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.css">
    <script src="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.js"></script>
    <style>
        h1 { text-align: center; margin-top: 20px; }
        label { font-weight: bold; margin-top: 10px; display: block; }
    </style>
</head>
<body>
    <header>
        <h1>Edit Blog</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="editor.php">Create Blog</a>
            <?php if(isset($_SESSION['username'])): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if ($m = get_flash('success')): ?><div class="flash flash-success"><?php echo $m; ?></div><?php endif; ?>
    <?php if ($m = get_flash('error')): ?><div class="flash flash-error"><?php echo $m; ?></div><?php endif; ?>

    <main>
        <form id="edit-form" action="edit_blog.php" method="POST">
            <input type="hidden" name="blog_id" value="<?php echo htmlspecialchars($blog_id); ?>">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>

            <label for="content">Content</label>
            <textarea id="content" name="content" required><?php echo htmlspecialchars($content); ?></textarea>

            <button type="submit" id="update-btn">Update Blog</button>
        </form>
    </main>

    <script>
        // Initialize SimpleMDE on the content textarea to match Create editor
        window.simplemde = new SimpleMDE({ element: document.getElementById("content") });
        var editForm = document.getElementById('edit-form');
        if (editForm) {
            editForm.addEventListener('submit', function (e) {
                try {
                    if (window.simplemde && typeof window.simplemde.value === 'function') {
                        document.getElementById('content').value = window.simplemde.value();
                    }
                } catch (err) {
                    console.error('Error syncing editor content:', err);
                }
            });
        }
        var updateBtn = document.getElementById('update-btn');
        if (updateBtn) {
            updateBtn.addEventListener('click', function (ev) {
                try {
                    if (window.simplemde && typeof window.simplemde.value === 'function') {
                        document.getElementById('content').value = window.simplemde.value();
                    }
                } catch (err) {
                    console.error('Error syncing on click:', err);
                }
            });
        }
    </script>
    <script src="jss/scripts.js"></script>
</body>
</html>
