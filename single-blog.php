<?php
require_once __DIR__ . '/init.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch the blog post using prepared statement
// IMPORTANT: Changed 'blogPost' to 'blogpost' in the SQL query.
$stmt = $conn->prepare("SELECT blogpost.id, blogpost.title, blogpost.content, blogpost.created_at, 
    blogpost.user_id, blogpost.image_path, user.username 
  FROM blogpost 
  JOIN user ON blogpost.user_id = user.id 
  WHERE blogpost.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VishaTalks - Post</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    .blog-single { 
      display: flex; 
      flex-direction: column; 
      align-items: center; 
      padding: 20px; 
      max-width: 1000px;
      margin: 0 auto;
    }
    .blog-title {
      font-size: 2.2rem;
      font-weight: 700;
      color: #f4d35e;
      margin-bottom: 15px;
      text-align: center;
      line-height: 1.3;
      text-shadow: 0 0 1px rgba(244, 211, 94, 0.2);
    }
    .post-meta {
      font-size: 0.9rem;
      color: #94a3b8;
      margin-bottom: 25px;
      text-align: center;
    }

    .blog-single-content {
        display: flex;
        gap: 20px;
        align-items: flex-start;
        width: 100%;
        max-width: 1000px;
    }
    .blog-image-left {
        flex-shrink: 0;
        width: 150px;
        height: 150px;
    }
    .blog-image-left img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .blog-text-wrapper {
        flex: 1;
    }
    .blog-content { margin: 15px 0; line-height: 1.6; }
    .blog-actions { margin-top: 10px; }
    form textarea { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; height: 100px; }
    form button { background: #007BFF; color: #fff; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    form button:hover { background: #0056b3; }
    /* Comment styles are defined in css/styles.css to maintain consistent theme and contrast */
  </style>
</head>
<body>
  <header>
    <h1>VishaTalks</h1>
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
    <div class="blog-single">
      <?php
      if ($result->num_rows > 0) {
          $row = $result->fetch_assoc();
          echo "<h2 class='blog-title'>" . htmlspecialchars($row["title"]) . "</h2>";
          echo "<p class='post-meta'>By " . htmlspecialchars($row["username"]) . " on " . date("F j, Y, g:i a", strtotime($row["created_at"])) . "</p>";
          
          echo "<div class='blog-single-content'>";
          
          // Display image if exists - on the left side
          if (!empty($row["image_path"])) {
              echo "<div class='blog-image-left'>";
              echo "<img src='" . htmlspecialchars($row["image_path"]) . "' alt='Blog image'>";
              echo "</div>";
          }
          
          echo "<div class='blog-text-wrapper'>";
          echo "<div class='blog-content'>" . nl2br(htmlspecialchars($row["content"])) . "</div>";
          echo "</div>"; // Close blog-text-wrapper
          echo "</div>"; // Close blog-single-content



          // Edit/Delete links for author
      if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']) {
        echo "<div class='blog-actions'>";
        echo "<a href='edit_blog.php?id=" . $row["id"] . "' class='action-link'>Edit</a> | ";
        // use POST form for deletion
        echo "<form method='POST' action='delete_blog.php' style='display:inline' onsubmit=\"return confirm('Are you sure?');\">";
        echo "<input type='hidden' name='id' value='" . intval($row['id']) . "'>";
        echo "<input type='hidden' name='csrf_token' value='" . htmlspecialchars(
          $_SESSION['csrf_token'] ?? '') . "'>";
        echo "<button type='submit' class='action-link'>Delete</button>";
        echo "</form>";
        echo "</div>";
      }

      // Comment form
      if(isset($_SESSION['user_id'])):
        // Ensure CSRF token present
        if (empty($_SESSION['csrf_token'])) {
          $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        ?>
        <form method="POST" action="add_comment.php">
          <textarea name="comment" placeholder="Write a comment..." required></textarea>
          <input type="hidden" name="blog_id" value="<?php echo $row['id']; ?>">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
          <button type="submit">Add Comment</button>
        </form>
      <?php else: ?>
        <p><a href="login.php">Login</a> to comment.</p>
          <?php endif; ?>

          <?php
      $blog_id = $row['id'];
      $cstmt = $conn->prepare("SELECT comments.comment, comments.created_at, user.username 
               FROM comments 
               JOIN user ON comments.user_id = user.id 
               WHERE blog_id = ? ORDER BY created_at ASC");
      $cstmt->bind_param('i', $blog_id);
      $cstmt->execute();
      $cres = $cstmt->get_result();

      if($cres->num_rows > 0){
        echo "<h3>Comments:</h3>";
        while($c = $cres->fetch_assoc()){
          echo "<div class='comment'><b>".htmlspecialchars($c['username'])."</b>: ".nl2br(htmlspecialchars($c['comment']))." <i>(".date("F j, Y, g:i a", strtotime($c['created_at'])).")</i></div>";
        }
      }
      $cstmt->close();
      } else {
          echo "<p>Blog not found.</p>";
      }
      $conn->close();
      ?>
    </div>
  </main>

  <footer>
    <p style="text-align:center;">&copy; 2025 VishaTalks</p>
  </footer>
</body>
</html>