<?php
require_once __DIR__ . '/init.php';
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- Debug logging (development only) ---
    $logFile = __DIR__ . '/debug.log';
    $logEntry = "[" . date('Y-m-d H:i:s') . "] create_blog POST hit\n";
    $logEntry .= "SESSION user_id=" . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL') . "\n";
    $logEntry .= "POST keys=" . implode(',', array_keys($_POST)) . "\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
    // ----------------------------------------
    // CSRF check
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // Log CSRF failure
        file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] CSRF failed\n", FILE_APPEND);
        set_flash('error', "Invalid CSRF token.");
        header('Location: editor.php');
        exit();
    }
    $user_id = $_SESSION["user_id"];
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
    // category is present in the editor form; include it in the insert
    $category = isset($_POST["category"]) ? trim($_POST["category"]) : '';

    if (empty($title) || empty($content) || empty($category)) {
        set_flash('error', "Title, Category and Content cannot be empty.");
        header("Location: editor.php");
        exit();
    }

    // Handle image upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB

        // Validate file type and size
        if (!in_array($file['type'], $allowed_types)) {
            set_flash('error', 'Only JPG, PNG and GIF images are allowed.');
            header('Location: editor.php');
            exit();
        }

        if ($file['size'] > $max_size) {
            set_flash('error', 'Image size must be less than 5MB.');
            header('Location: editor.php');
            exit();
        }

        // Create uploads directory if it doesn't exist
        $upload_dir = __DIR__ . '/uploads';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $filepath = $upload_dir . '/' . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $image_path = 'uploads/' . $filename;
        } else {
            set_flash('error', 'Failed to upload image.');
            header('Location: editor.php');
            exit();
        }
    }

    // Use prepared statements (use $conn from inc/init.php)
    $stmt = $conn->prepare("INSERT INTO blogpost (user_id, title, content, category, image_path) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        set_flash('error', 'Database error: ' . $conn->error);
        header('Location: editor.php');
        exit();
    }
    $stmt->bind_param("issss", $user_id, $title, $content, $category, $image_path);

    if ($stmt->execute()) {
        file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] Insert succeeded\n", FILE_APPEND);
        set_flash('success', "Blog created successfully!");
        $stmt->close();
        header("Location: index.php");
        exit();
    } else {
        $err = $stmt->error;
        file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] Insert failed: " . $err . "\n", FILE_APPEND);
        $stmt->close();
        set_flash('error', 'Error: ' . $err);
        header('Location: editor.php');
        exit();
    }
}
?>
