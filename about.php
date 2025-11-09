<?php
require_once __DIR__ . '/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - VishaTalks</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .about-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #1a2333 0%, #0f1724 100%);
        }

        .about-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .about-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .about-header h1 {
            color: #f4d35e;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .about-content {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(244, 211, 94, 0.1);
        }

        .about-content p {
            color: #e6eef8;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .about-content .highlight {
            color: #f4d35e;
            font-weight: 600;
        }

        .mission-values {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .value-card {
            background: rgba(15, 23, 42, 0.6);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid rgba(244, 211, 94, 0.1);
            transition: transform 0.3s ease;
        }

        .value-card:hover {
            transform: translateY(-5px);
            border-color: rgba(244, 211, 94, 0.3);
        }

        .value-card h3 {
            color: #f4d35e;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .value-card p {
            color: #94a3b8;
            font-size: 1rem;
            line-height: 1.6;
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
        </div>
    </header>

    <main>
        <section class="about-section">
            <div class="about-container">
                <div class="about-header">
                    <h1>About VishaTalks</h1>
                </div>
                <div class="about-content">
                    <p>Welcome to <span class="highlight">VishaTalks</span>, a vibrant community-driven blog platform where ideas meet inspiration. Established in 2025, our platform serves as a digital crossroads where passionate writers, thinkers, and readers converge to share knowledge, experiences, and insights.</p>
                    
                    <p>At VishaTalks, we believe in the power of storytelling and the impact of shared experiences. Our platform is designed to foster meaningful discussions across various topics including Technology, Life, Travel, and Food. We provide a space where both seasoned writers and newcomers can express themselves freely and connect with an engaged audience.</p>

                    <div class="mission-values">
                        <div class="value-card">
                            <h3>Our Mission</h3>
                            <p>To create an inclusive platform that empowers voices, encourages authentic expression, and facilitates meaningful connections through quality content sharing.</p>
                        </div>
                        
                        <div class="value-card">
                            <h3>Our Vision</h3>
                            <p>To become the premier destination for thoughtful discourse and knowledge sharing, where every story finds its audience and every reader finds inspiration.</p>
                        </div>
                        
                        <div class="value-card">
                            <h3>Our Values</h3>
                            <p>
                                • Quality Content<br>
                                • Community First<br>
                                • Inclusive Platform<br>
                                • Authentic Expression
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <?php
                    $categories = ['Tech', 'Life', 'Travel', 'Food'];
                    foreach($categories as $cat): 
                    ?>
                        <li><a href="index.php?category=<?php echo urlencode($cat); ?>"><?php echo htmlspecialchars($cat); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 VishaTalks. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>