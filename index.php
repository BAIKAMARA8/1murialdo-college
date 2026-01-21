<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Murialdo Institute - Excellence in Education and Innovation">

    <!-- PWA Configuration -->
    <link rel="manifest" href="/manifest.json">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Murialdo">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Murialdo Institute">
    <meta name="msapplication-TileColor" content="#2c3e50">
    <meta name="theme-color" content="#2c3e50">

    <title>Murialdo Institute - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Header -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <i class="fas fa-graduation-cap"></i>
                <span>Murialdo Institute</span>
            </div>
            
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <ul class="nav-menu" id="navMenu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li class="dropdown">
                    <a href="#departments" class="nav-link dropdown-toggle">Departments <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="departments.php?dept=1">Catering & Hospitality</a></li>
                        <li><a href="departments.php?dept=2">Hair Dressing & Make up</a></li>
                        <li><a href="departments.php?dept=3">Fashion Design</a></li>
                        <li><a href="departments.php?dept=4">Building & Construction</a></li>
                        <li><a href="departments.php?dept=5">Electrical Installation</a></li>
                        <li><a href="departments.php?dept=6">Welding & Forging</a></li>
                        <li><a href="departments.php?dept=7">Computer Science</a></li>
                        <li><a href="departments.php?dept=8">Accounting</a></li>
                        <li><a href="departments.php?dept=9">Logistics</a></li>
                    </ul>
                </li>
                <li><a href="staff.php" class="nav-link">Lecturers</a></li>
                <li><a href="principals.php" class="nav-link">Principals</a></li>
                <li><a href="apply.php" class="nav-link btn-apply">Apply Now</a></li>
                <li><a href="student-login.php" class="nav-link"><i class="fas fa-user-graduate"></i> Student Portal</a></li>
                <li class="dropdown">
                    <a href="#admin" class="nav-link dropdown-toggle">Admin <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="admin/login.php">Admin Login</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
j
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-background" style="background-image: url('assets/images/cb1.jpeg');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Welcome Murialdo Institute</h1>
            <p class="hero-tagline">Excellence in Education and Innovation</p>
            <p class="hero-subtitle">Specialized Training in Management, Entrepreneurship, Science and Technology</p>
            <div class="hero-buttons">
                <a href="apply.php" class="btn btn-primary">Apply Now</a>
                <a href="#departments" class="btn btn-secondary">Explore Courses</a>
                <a href="student-login.php" class="btn btn-white"><i class="fas fa-user-graduate"></i> Student Portal</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section about-section" id="about">
        <div class="container">
            <h2 class="section-title">About Murialdo Institute</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Murialdo Institute of Management Entrepreneurship Science and Technology is a leading educational institution located in Housing Kissy, Freetown, Sierra Leone. We are committed to providing quality education and practical training in various fields.</p>
                    <p>Our mission is to develop skilled professionals who are equipped with the knowledge and practical experience needed for the job market. We offer comprehensive programs in:</p>
                    <ul class="features-list">
                        <li><i class="fas fa-check-circle"></i> Management & Entrepreneurship</li>
                        <li><i class="fas fa-check-circle"></i> Information Technology</li>
                        <li><i class="fas fa-check-circle"></i> Hospitality & Tourism</li>
                        <li><i class="fas fa-check-circle"></i> Construction & Engineering</li>
                        <li><i class="fas fa-check-circle"></i> Fashion & Beauty</li>
                        <li><i class="fas fa-check-circle"></i> Accounting & Finance</li>
                    </ul>
                </div>
                <div class="about-image">
                    <img src="assets/images/cb1.jpeg" alt="Murialdo Institute Building" class="img-responsive">
                </div>
            </div>
        </div>
    </section>

    <!-- Departments Preview Section -->
    <section class="section departments-section" id="departments">
        <div class="container">
            <h2 class="section-title">Our  Departments</h2>
            <div class="departments-grid">
                <div class="dept-card" onclick="location.href='departments.php?dept=1';">
                    <div class="dept-card-image">
                        <img src="assets/images/catering.jpeg" alt="Catering & Hospitality">
                    </div>
                    <h3>Catering & Hospitality</h3>
                    <p>Professional training in food preparation, hospitality management</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=2';">
                    <div class="dept-card-image">
                        <img src="assets/images/hair dressing.jpeg" alt="Hair Dressing">
                    </div>
                    <h3>Hair Dressing & Make up</h3>
                    <p>Beauty and cosmetology professional training</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=3';">
                    <div class="dept-card-image">
                        <img src="assets/images/fashion design.jpeg" alt="Fashion Design">
                    </div>
                    <h3>Dress Making & Fashion Design</h3>
                    <p>Fashion design and garment production expertise</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=4';">
                    <div class="dept-card-image">
                        <img src="assets/images/building.jpeg" alt="Construction">
                    </div>
                    <h3>Building & Construction</h3>
                    <p>Civil engineering and construction management</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=5';">
                    <div class="dept-card-image">
                        <img src="assets/images/installation2.jpeg" alt="Electrical">
                    </div>
                    <h3>Electrical Installation</h3>
                    <p>Electrical systems and industrial applications</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=6';">
                    <div class="dept-card-image">
                        <img src="assets/images/welding and forging.jpeg." alt="Welding">
                    </div>
                    <h3>Welding & Forging</h3>
                    <p>Metal fabrication and welding techniques</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=7';">
                    <div class="dept-card-image">
                        <img src="assets/images/hardware.jpeg" alt="Computer Science">
                    </div>
                    <h3>Computer Science & Hardware</h3>
                    <p>IT fundamentals and hardware maintenance</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=8';">
                    <div class="dept-card-image">
                        <img src="assets/images/accounting .jpeg" alt="Accounting">
                    </div>
                    <h3>Accounting</h3>
                    <p>Accounting principles and financial management</p>
                </div>

                <div class="dept-card" onclick="location.href='departments.php?dept=9';">
                    <div class="dept-card-image">
                        <img src="assets/images/logistics.jpeg" alt="Logistics">
                    </div>
                    <h3>Logistics</h3>
                    <p>Supply chain management and distribution</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Stats Section -->
    <section class="section stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">9</div>
                    <p>Departments</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">21+</div>
                    <p>Qualified Lecturers</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">9</div>
                    <p>Courses Offered</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">15+</div>
                    <p>Years of Excellence</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Start Your Journey?</h2>
            <p>Join Murialdo Institute and transform your future</p>
            <a href="apply.php" class="btn btn-large btn-white">Apply Today</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About Murialdo</h4>
                    <p>Murialdo Institute of Management Entrepreneurship Science and Technology - Your gateway to success.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#departments">Departments</a></li>
                        <li><a href="staff.php">Lecturers</a></li>
                        <li><a href="principals.php">Principals</a></li>
                        <li><a href="apply.php">Apply</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p>Location: Housing Kissy, Freetown</p>
                    <p>Phone: +232 74 334 556</p>
                    <p>Email: info@murialdo.edu.sl</p>
                </div>
                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Murialdo Institute. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <?php 
    $page_title = 'Murialdo Institute - Home';
    $page_description = 'Excellence in Education and Innovation - Specialized Training in Management, Entrepreneurship, Science and Technology';
    include 'partials/qr_share_widget.php'; 
    ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
