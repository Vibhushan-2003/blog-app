<?php
require_once __DIR__ . '/init.php';
if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Get user information
$stmt = $conn->prepare("SELECT username, email FROM user WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email);
$stmt->fetch();
$stmt->close();

// Get user statistics
// IMPORTANT: Changed 'blogPost' to 'blogpost' in the SQL query.
$stats_stmt = $conn->prepare("SELECT 
    (SELECT COUNT(*) FROM blogpost WHERE user_id = ?) as total_posts,
    (SELECT COUNT(*) FROM comments WHERE user_id = ?) as total_comments");
$stats_stmt->bind_param("ii", $user_id, $user_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();
$stats_stmt->close();

// Get user's blog posts
// IMPORTANT: Changed 'blogPost' to 'blogpost' in the SQL query.
$posts_stmt = $conn->prepare("SELECT id, title, content, category, image_path, created_at 
    FROM blogpost 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10");
$posts_stmt->bind_param("i", $user_id);
$posts_stmt->execute();
$posts_result = $posts_stmt->get_result();
$posts_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VishaTalks - Profile</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    .profile-header {
      background: linear-gradient(135deg, #1e293b, #0f172a);
      padding: 40px 20px;
      text-align: center;
      border-bottom: 2px solid rgba(244, 211, 94, 0.2);
      margin-bottom: 30px;
    }
    .profile-avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f4d35e, #ffd60a);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 3rem;
      color: #0f172a;
      font-weight: 700;
      border: 4px solid rgba(244, 211, 94, 0.3);
      box-shadow: 0 8px 20px rgba(244, 211, 94, 0.2);
    }
    .profile-name {
      font-size: 2rem;
      color: #f4d35e;
      margin: 10px 0;
      font-weight: 700;
    }
    .profile-email {
      color: #94a3b8;
      font-size: 1rem;
      margin-bottom: 10px;
    }
    .profile-joined {
      color: #64748b;
      font-size: 0.9rem;
    }
    .profile-stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin: 30px 0;
      max-width: 1000px;
      margin-left: auto;
      margin-right: auto;
    }
    .stat-card-profile {
      background: linear-gradient(135deg, #1e293b, #0f172a);
      padding: 25px;
      border-radius: 12px;
      text-align: center;
      border: 1px solid rgba(244, 211, 94, 0.1);
      transition: all 0.3s ease;
    }
    .stat-card-profile:hover {
      transform: translateY(-5px);
      border-color: rgba(244, 211, 94, 0.3);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }
    .stat-card-profile .stat-number {
      font-size: 2.5rem;
      color: #f4d35e;
      font-weight: 700;
      margin-bottom: 10px;
    }
    .stat-card-profile .stat-label {
      color: #94a3b8;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .profile-section {
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
    }
    .section-title {
      font-size: 1.8rem;
      color: #f4d35e;
      margin-bottom: 25px;
      padding-bottom: 10px;
      border-bottom: 2px solid rgba(244, 211, 94, 0.2);
    }
    .profile-posts {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .profile-post-card {
      background: #141b27;
      border-radius: 12px;
      padding: 20px;
      border: 1px solid rgba(244, 211, 94, 0.1);
      transition: all 0.3s ease;
    }
    .profile-post-card:hover {
      transform: translateY(-3px);
      border-color: rgba(244, 211, 94, 0.3);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    }
    .profile-post-title {
      font-size: 1.2rem;
      color: #f4d35e;
      margin-bottom: 10px;
    }
    .profile-post-title a {
      color: #f4d35e;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .profile-post-title a:hover {
      color: #fff;
    }
    .profile-post-meta {
      font-size: 0.85rem;
      color: #94a3b8;
      margin-bottom: 12px;
    }
    .profile-post-content {
      font-size: 0.9rem;
      color: #d1d5db;
      line-height: 1.6;
      margin-bottom: 15px;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .profile-post-actions {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      padding-top: 15px;
      border-top: 1px solid rgba(244, 211, 94, 0.1);
    }
    .profile-post-actions a {
      padding: 8px 15px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.85rem;
      transition: all 0.3s ease;
    }
    .btn-edit {
      background: rgba(244, 211, 94, 0.1);
      color: #f4d35e;
      border: 1px solid rgba(244, 211, 94, 0.2);
    }
    .btn-edit:hover {
      background: rgba(244, 211, 94, 0.2);
      border-color: rgba(244, 211, 94, 0.4);
    }
    .btn-view {
      background: rgba(56, 189, 248, 0.1);
      color: #38bdf8;
      border: 1px solid rgba(56, 189, 248, 0.2);
    }
    .btn-view:hover {
      background: rgba(56, 189, 248, 0.2);
      border-color: rgba(56, 189, 248, 0.4);
    }
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #94a3b8;
    }
    .empty-state i {
      font-size: 4rem;
      margin-bottom: 20px;
      color: #64748b;
    }
    .empty-state h3 {
      color: #f4d35e;
      margin-bottom: 10px;
    }
    .empty-state p {
      margin-bottom: 20px;
    }
    .empty-state a {
      /* Added style for better visibility in a dark theme */
      background: #f4d35e; 
      color: #0f172a; 
      text-decoration: none; 
      border-radius: 8px; 
      font-weight: 600;
    }
  </style>
</head>
<body>
  <header>
    <div class="header-inner">
      <div class="header-left">
          <div class="logo-and-title">
            <div class="logo-container">
              <img src="images/logo.jpg" alt="VishaTalks Logo" class="logo-image">
            </div>
            <h1 class="site-title">VishaTalks</h1>
          </div>
          <nav class="main-nav">
            <a href="index.php">Home</a>
            <a href="editor.php">Create Blog</a>
            <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
          </nav>
      </div>
    </div>
  </header>

  <?php if ($m = get_flash('success')): ?><div class="flash flash-success"><?php echo $m; ?></div><?php endif; ?>
  <?php if ($m = get_flash('error')): ?><div class="flash flash-error"><?php echo $m; ?></div><?php endif; ?>

  <main>
    <div class="profile-header">
      <div class="profile-avatar">
        <?php echo strtoupper(substr($username, 0, 1)); ?>
      </div>
      <h1 class="profile-name"><?php echo htmlspecialchars($username); ?></h1>
      <p class="profile-email"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($email); ?></p>
    </div>

    <div class="container">
      <div class="profile-stats">
        <div class="stat-card-profile">
          <div class="stat-number"><?php echo $stats['total_posts']; ?></div>
          <div class="stat-label"><i class="fas fa-blog"></i> Blog Posts</div>
        </div>
        <div class="stat-card-profile">
          <div class="stat-number"><?php echo $stats['total_comments']; ?></div>
          <div class="stat-label"><i class="fas fa-comments"></i> Comments</div>
        </div>
      </div>
    </div>

    <div class="profile-section">
      <h2 class="section-title"><i class="fas fa-blog"></i> My Blog Posts</h2>
      
      <?php if ($posts_result->num_rows > 0): ?>
        <div class="profile-posts">
          <?php while($post = $posts_result->fetch_assoc()): 
            $preview = substr(strip_tags($post['content']), 0, 120) . "...";
          ?>
            <div class="profile-post-card">
              <?php if (!empty($post['image_path'])): ?>
                <div style="margin-bottom: 15px;">
                  <img src="<?php echo htmlspecialchars($post['image_path']); ?>" 
                      alt="Post image" 
                      style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
                </div>
              <?php endif; ?>
              
              <h3 class="profile-post-title">
                <a href="single-blog.php?id=<?php echo $post['id']; ?>">
                  <?php echo htmlspecialchars($post['title']); ?>
                </a>
              </h3>
              
              <div class="profile-post-meta">
                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($post['category'] ?? 'Uncategorized'); ?> | 
                <i class="fas fa-clock"></i> <?php echo date("M j, Y", strtotime($post['created_at'])); ?>
              </div>
              
              <div class="profile-post-content">
                <?php echo htmlspecialchars($preview); ?>
              </div>
              
              <div class="profile-post-actions">
                <a href="single-blog.php?id=<?php echo $post['id']; ?>" class="btn-view">
                  <i class="fas fa-eye"></i> View
                </a>
                <a href="edit_blog.php?id=<?php echo $post['id']; ?>" class="btn-edit">
                  <i class="fas fa-edit"></i> Edit
                </a>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-blog"></i>
          <h3>No Blog Posts Yet</h3>
          <p>Start sharing your thoughts with the community!</p>
          <a href="editor.php" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: #f4d35e; color: #0f172a; text-decoration: none; border-radius: 8px; font-weight: 600;">
            <i class="fas fa-plus"></i> Create Your First Post
          </a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3>About VishaTalks</h3>
        <p>A community-driven blog platform where ideas meet inspiration.</p>
      </div>
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="editor.php">Create Blog</a></li>
          <li><a href="profile.php">Profile</a></li>
          <li><a href="about.php">About Us</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 VishaTalks. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>