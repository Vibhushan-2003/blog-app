<?php
require_once __DIR__ . '/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - VishaTalks</title>
    <link rel="stylesheet" href="css/styles.css">
    <!-- Font Awesome 6.5 for social media icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .contact-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #1a2333 0%, #0f1724 100%);
            min-height: 60vh;
        }

        .contact-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .contact-header h1 {
            color: #f4d35e;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .contact-content {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(244, 211, 94, 0.1);
            text-align: center;
        }

        .contact-content p {
            color: #e6eef8;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 40px 0;
        }

        .social-button {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            text-decoration: none;
            color: white;
            font-size: 2rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .social-button:hover {
            transform: translateY(-8px);
        }

        .social-button .tooltip {
            position: absolute;
            bottom: -40px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 0.9rem;
            opacity: 0;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .social-button:hover .tooltip {
            opacity: 1;
            bottom: -35px;
        }

        /* LinkedIn styling */
        .social-button.linkedin {
            background: #0077B5;
            box-shadow: 0 5px 15px rgba(0, 119, 181, 0.3);
        }

        .social-button.linkedin:hover {
            background: #006396;
            box-shadow: 0 8px 25px rgba(0, 119, 181, 0.4);
        }

        /* Instagram styling */
        .social-button.instagram {
            background: #E4405F;
            background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%,#d6249f 60%,#285AEB 90%);
            box-shadow: 0 5px 15px rgba(228, 64, 95, 0.3);
        }

        .social-button.instagram:hover {
            background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%,#d6249f 60%,#285AEB 90%);
            box-shadow: 0 8px 25px rgba(228, 64, 95, 0.4);
            filter: brightness(110%);
        }

        /* Facebook styling */
        .social-button.facebook {
            background: #1877F2;
            box-shadow: 0 5px 15px rgba(24, 119, 242, 0.3);
        }

        .social-button.facebook:hover {
            background: #0d65d9;
            box-shadow: 0 8px 25px rgba(24, 119, 242, 0.4);
        }

        /* X (Twitter) styling */
        .social-button.twitter {
            background: #000000;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .social-button.twitter:hover {
            background: #141414;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }

        .contact-info {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(244, 211, 94, 0.1);
        }

        .contact-info p {
            color: #94a3b8;
            font-size: 1rem;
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
        <section class="contact-section">
            <div class="contact-container">
                <div class="contact-header">
                    <h1>Contact Us</h1>
                </div>
                <div class="contact-content">
                    <p>Connect with us through your preferred platform!</p>
                    
                    <div class="social-icons">
                        <a href="https://www.linkedin.com/in/vibhushan-ganeshan-290219210/" target="_blank" class="social-button linkedin">
                            <i class="fab fa-linkedin-in"></i>
                            <span class="tooltip">LinkedIn</span>
                        </a>

                        <a href="https://www.instagram.com/vibhush2003" target="_blank" class="social-button instagram">
                            <i class="fab fa-instagram"></i>
                            <span class="tooltip">Instagram</span>
                        </a>

                        <a href="https://www.facebook.com/share/19ozqYpmEo/" target="_blank" class="social-button facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span class="tooltip">Facebook</span>
                        </a>

                        <a href="https://x.com/vibhush2003" target="_blank" class="social-button twitter">
                            <i class="fa-brands fa-x-twitter"></i>
                            <span class="tooltip">X (Twitter)</span>
                        </a>
                    </div>

                    <div class="contact-info">
                        <p>We typically respond within 24 hours.</p>
                        <p>Operating hours: Monday - Friday, 9:00 AM - 6:00 PM</p>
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
                    <li><a href="contact.php">Contact</a></li>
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