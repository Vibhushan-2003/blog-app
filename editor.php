<?php
require_once __DIR__ . '/init.php';

// Require login to create a blog
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// --- CSRF Token Generation ---
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<?php if ($m = get_flash('success')): ?><div class="flash flash-success"><?php echo $m; ?></div><?php endif; ?>
<?php if ($m = get_flash('error')): ?><div class="flash flash-error"><?php echo $m; ?></div><?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VishaTalks - Create Post</title>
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
  <h1>Create a New Blog</h1>
  
  <form id="blog-form" action="create_blog.php" method="POST" enctype="multipart/form-data">
    <!-- CSRF Token -->
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

    <label for="title">Title:</label>
    <input type="text" id="title" name="title" required>

    <label for="category">Category:</label>
    <select id="category" name="category" required>
      <option value="">--Select Category--</option>
      <option value="Tech">Tech</option>
      <option value="Life">Life</option>
      <option value="Travel">Travel</option>
      <option value="Food">Food</option>
    </select>

    <label for="image">Image (optional):</label>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
    <small style="display:block;margin-top:5px;color:#666;">
      Allowed: JPG, PNG, GIF (max 5MB)
    </small>

    <label for="content">Content:</label>
    <textarea id="content" name="content" required></textarea>

    <button type="submit" id="publish-btn">Publish Blog</button>
  </form>

  <script>
    // Initialize SimpleMDE
    window.simplemde = new SimpleMDE({ element: document.getElementById("content") });

    var blogForm = document.getElementById('blog-form');
    if (blogForm) {
      blogForm.addEventListener('submit', function (e) {
        try {
          if (window.simplemde && typeof window.simplemde.value === 'function') {
            document.getElementById('content').value = window.simplemde.value();
          }
        } catch (err) {
          console.error('Error syncing editor content:', err);
        }
      });
    }

    // Fallback on button click
    var publishBtn = document.getElementById('publish-btn');
    if (publishBtn) {
      publishBtn.addEventListener('click', function (ev) {
        try {
          if (window.simplemde && typeof window.simplemde.value === 'function') {
            document.getElementById('content').value = window.simplemde.value();
          }
        } catch (err) {
          console.error('Error syncing on click:', err);
        }

        var title = document.getElementById('title') ? document.getElementById('title').value.trim() : '';
        var content = document.getElementById('content') ? document.getElementById('content').value.trim() : '';
        var category = document.getElementById('category') ? document.getElementById('category').value.trim() : '';

        if (!title || !content || !category) {
          alert('Please fill Title, Category and Content.');
          ev.preventDefault();
          return false;
        }
        blogForm.submit();
      });
    }
  </script>
  <script src="jss/scripts.js"></script>
</body>
</html>
