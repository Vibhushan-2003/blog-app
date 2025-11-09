<?php
/**
 * Homepage - Lists all blog posts with search and category filtering
 * Features:
 * - Pagination
 * - Search functionality
 * - Category filtering
 */

require_once __DIR__ . '/init.php';

// Process and sanitize search query
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Available blog categories
$categories = ['All', 'Tech', 'Life', 'Travel', 'Food'];
$selected_cat = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : 'All';

// Configure pagination
$blogs_per_page = 5;  // Number of posts per page
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;  // Current page, minimum 1
$offset = ($page - 1) * $blogs_per_page;

// Construct base query for blog posts
$sql = "SELECT 
            blogpost.id,
            blogpost.title,
            blogpost.content,
            blogpost.created_at,
            blogpost.user_id,
            blogpost.category,
            blogpost.image_path,
            user.username 
        FROM blogpost 
        JOIN user ON blogpost.user_id = user.id";

// Apply search and category filters
$conditions = [];

// Add search condition if search term exists
if ($search) {
    $conditions[] = "(blogpost.title LIKE '%$search%' OR user.username LIKE '%$search%')";
}

// Add category filter if specific category selected
if ($selected_cat && $selected_cat != 'All') {
    $conditions[] = "blogpost.category='$selected_cat'";
}

// Combine all conditions if any exist
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

// Order and Pagination
$sql .= " ORDER BY created_at DESC LIMIT $blogs_per_page OFFSET $offset";
$result = $conn->query($sql);

// Count total blogs for pagination
$count_sql = "SELECT COUNT(*) as total FROM blogpost 
              JOIN user ON blogpost.user_id = user.id";
if ($conditions) {
    $count_sql .= " WHERE " . implode(" AND ", $conditions);
}
$count_result = $conn->query($count_sql);
$total_blogs = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_blogs / $blogs_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VishaTalks - Home</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
            <?php if(isset($_SESSION['username'])): ?>
              <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
              <a href="profile.php">Profile</a>
              <a href="logout.php">Logout</a>
            <?php else: ?>
              <a href="login.php">Login</a>
              <a href="register.php">Register</a>
            <?php endif; ?>
          </nav>
      </div>

      <div class="header-right">
        <!-- Search Form -->
        <form method="GET" action="index.php" class="search-form">
          <input type="text" name="search" placeholder="Search blogs..." value="<?php echo htmlspecialchars($search); ?>">
          <button type="submit">Search</button>
        </form>

        <!-- Category Dropdown -->
        <form method="GET" action="index.php" class="category-form">
            <select name="category" onchange="this.form.submit()">
                <?php foreach($categories as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo $selected_cat==$cat?'selected':''; ?>><?php echo $cat; ?></option>
                <?php endforeach; ?>
            </select>
            <!-- Keep search term when changing category -->
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
        </form>
      </div>
    </div>
  </header>

  <?php if ($m = get_flash('success')): ?><div class="flash flash-success"><?php echo $m; ?></div><?php endif; ?>
  <?php if ($m = get_flash('error')): ?><div class="flash flash-error"><?php echo $m; ?></div><?php endif; ?>

  <main>
    <div class="blog-list">
      <?php
      if ($result->num_rows > 0) {
          echo "<div class='blog-container'>";
          while($row = $result->fetch_assoc()) {
              $preview = substr(strip_tags($row["content"]), 0, 150) . "...";
              
              echo "<div class='blog-post' id='blog-{$row['id']}'>";
              echo "<div class='blog-content-wrapper'>";
              
              // Display image if exists - on the left side
              if (!empty($row["image_path"])) {
                  echo "<div class='blog-image-left'>";
                  echo "<a href='single-blog.php?id=" . $row["id"] . "'>";
                  echo "<img src='" . htmlspecialchars($row["image_path"]) . "' alt='Blog image'>";
                  echo "</a>";
                  echo "</div>";
              }
              
              echo "<div class='blog-text-content'>";
              echo "<h2><a href='single-blog.php?id=" . $row["id"] . "'>" . htmlspecialchars($row["title"]) . "</a></h2>";
              echo "<div class='post-meta'>By " . htmlspecialchars($row["username"]) . " | " . htmlspecialchars($row['category']) . "</div>";
              echo "<div class='blog-content'>" . $preview . "</div>";
              
              echo "<div class='blog-footer'>";
              echo "<a href='single-blog.php?id=" . $row["id"] . "' class='read-more'>Read More <i class='fas fa-arrow-right'></i></a>";
              
              if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']) {
                  echo "<div class='blog-actions'>";
                  echo "<a href='edit_blog.php?id=" . $row["id"] . "' class='action-link' title='Edit'><i class='fas fa-edit'></i></a>";
                  echo "<form method='POST' action='delete_blog.php' style='display:inline' onsubmit=\"return confirm('Are you sure you want to delete this blog?');\">";
                  echo "<input type='hidden' name='id' value='" . intval($row['id']) . "'>";
                  echo "<input type='hidden' name='csrf_token' value='" . htmlspecialchars($_SESSION['csrf_token'] ?? '') . "'>";
                  echo "<button type='submit' class='action-link' title='Delete'><i class='fas fa-trash'></i></button>";
                  echo "</form>";
                  echo "</div>";
              }
              echo "</div>"; // Close blog-footer
              echo "</div>"; // Close blog-text-content
              echo "</div>"; // Close blog-content-wrapper
              echo "</div>"; // Close blog-post
          }
          echo "</div>"; // Close blog-container
      } else {
          echo "<p style='text-align:center;'>No blogs found.</p>";
      }

      // Pagination Links
      if ($total_pages > 1) {
          echo '<div class="pagination">';
          for ($i = 1; $i <= $total_pages; $i++) {
              if ($i == $page) {
                  echo "<strong>$i</strong> ";
              } else {
                  echo "<a href='index.php?page=$i";
                  if($search) echo "&search=".urlencode($search);
                  if($selected_cat) echo "&category=".urlencode($selected_cat);
                  echo "'>$i</a> ";
              }
          }
          echo '</div>';
      }
      ?>
    </div>
  </main>

  <!-- Featured Categories Section -->
  <section class="featured-categories">
    <div class="container">
      <h2>Explore Categories</h2>
      <div class="category-grid">
        <?php foreach($categories as $cat): 
          if($cat !== 'All'):
            $cat_count = $conn->query("SELECT COUNT(*) as count FROM blogpost WHERE category='$cat'")->fetch_assoc()['count'];
        ?>
          <a href="index.php?category=<?php echo urlencode($cat); ?>" class="category-card">
            <h3><?php echo htmlspecialchars($cat); ?></h3>
            <p><?php echo $cat_count; ?> posts</p>
          </a>
        <?php 
          endif;
        endforeach; 
        ?>
      </div>
    </div>
  </section>

  <!-- Newsletter Section -->
  <section class="newsletter-section">
    <div class="container">
      <div class="newsletter-content">
        <h2>Subscribe to Our Newsletter</h2>
        <p>Stay updated with our latest blog posts and news!</p>
        <form class="newsletter-form" method="POST" action="#">
          <input type="email" name="email" placeholder="Enter your email address" required>
          <button type="submit">Subscribe</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats-section">
    <div class="container">
      <div class="stats-grid">
        <?php
        // Default values
        $total_posts = 0;
        $total_authors = 0;
        $total_comments = 0;
        $db_error = false;

        if (!isset($conn) || $conn->connect_errno) {
            $db_error = true;
        } else {
            try {
                $result_posts = $conn->query("SELECT COUNT(*) AS count FROM blogpost");
                if ($result_posts && $result_posts->num_rows > 0) {
                    $total_posts = $result_posts->fetch_assoc()['count'];
                }

                $result_authors = $conn->query("SELECT COUNT(DISTINCT user_id) AS count FROM blogpost");
                if ($result_authors && $result_authors->num_rows > 0) {
                    $total_authors = $result_authors->fetch_assoc()['count'];
                }

                $result_comments = $conn->query("SELECT COUNT(*) AS count FROM comments");
                if ($result_comments && $result_comments->num_rows > 0) {
                    $total_comments = $result_comments->fetch_assoc()['count'];
                }

            } catch (Exception $e) {
                $db_error = true;
            }
        }

        if ($db_error) {
            echo '<div class="stat-card" style="grid-column: span 3; text-align:center;">
                    <p style="color:red; font-weight:bold;">⚠️ Unable to load statistics right now. Please try again later.</p>
                  </div>';
        } else {
        ?>
        <div class="stat-card">
          <h3><?php echo $total_posts; ?></h3>
          <p>Total Posts</p>
        </div>
        <div class="stat-card">
          <h3><?php echo $total_authors; ?></h3>
          <p>Authors</p>
        </div>
        <div class="stat-card">
          <h3><?php echo $total_comments; ?></h3>
          <p>Comments</p>
        </div>
        <?php } ?>
      </div>
    </div>
  </section>

  <!-- Footer Section -->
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
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h3>Categories</h3>
        <ul>
          <?php 
          if (isset($categories) && is_array($categories)) {
              foreach ($categories as $cat): 
                  if($cat !== 'All'):
          ?>
            <li><a href="index.php?category=<?php echo urlencode($cat); ?>"><?php echo htmlspecialchars($cat); ?></a></li>
          <?php 
                  endif;
              endforeach; 
          } else {
              echo '<li>No categories found</li>';
          }
          ?>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 VishaTalks. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>
