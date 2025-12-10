<?php include 'inc/db.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>About - Student Management System</title>
  <link rel="stylesheet" href="assets/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="site-header">
  <div class="container header-flex">
    <div class="logo-box">
      <div class="logo-icon">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <div class="logo-text">
        <h1>Student Management</h1>
        <span class="tagline">Excellence in Education</span>
      </div>
    </div>

    <nav class="nav-bar">
      <a href="index.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
      <a href="about.php" class="nav-link active"><i class="fas fa-info-circle"></i> About</a>
      <a href="register_student.php" class="nav-link"><i class="fas fa-user-plus"></i> Register Student</a>
      <a href="register_lecturer.php" class="nav-link"><i class="fas fa-chalkboard-teacher"></i> Register Lecturer</a>
      <a href="enter_marks.php" class="nav-link"><i class="fas fa-pen"></i> Enter Marks</a>
      <a href="view_results.php" class="nav-link"><i class="fas fa-chart-line"></i> View Results</a>
      <a href="contact.php" class="nav-btn"><i class="fas fa-envelope"></i> Contact</a>
    </nav>

    <div class="mobile-menu-toggle" id="mobileMenuToggle">
      <i class="fas fa-bars"></i>
    </div>
  </div>
</header>

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <div class="page-header-content">
      <h1 class="page-title">About Our System</h1>
      <p class="page-subtitle">Learn more about our comprehensive student management platform</p>
    </div>
  </div>
</section>

<!-- About Content -->
<main class="container main-content">
  
  <!-- Mission Section -->
  <section class="about-section">
    <div class="about-grid">
      <div class="about-text">
        <div class="section-badge">Our Mission</div>
        <h2>Transforming Education Management</h2>
        <p>This Student Management System is a comprehensive web application developed for the MIT122 Interactive Web Design and Development course. It demonstrates the power of modern web technologies in creating efficient, user-friendly educational platforms.</p>
        <p>Our system combines client-side and server-side scripting with a robust relational database to deliver typical CRUD operations used in real-world information systems. We're committed to making education management accessible, secure, and efficient.</p>
      </div>
      <div class="about-image">
        <div class="image-card">
          <i class="fas fa-laptop-code"></i>
          <h3>Modern Technology</h3>
          <p>Built with PHP, MySQL, and modern web standards</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Overview -->
  <section class="features-overview">
    <div class="section-header">
      <span class="section-badge">Key Features</span>
      <h2 class="section-title">What Makes Us Special</h2>
    </div>

    <div class="features-list">
      <div class="feature-item">
        <div class="feature-number">01</div>
        <div class="feature-content">
          <div class="feature-icon-small">
            <i class="fas fa-user-graduate"></i>
          </div>
          <h3>Student & Lecturer Registration</h3>
          <p>Comprehensive registration system with unique identifiers for both students and lecturers. Easy profile management and data organization.</p>
        </div>
      </div>

      <div class="feature-item">
        <div class="feature-number">02</div>
        <div class="feature-content">
          <div class="feature-icon-small">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h3>Secure Marks Entry</h3>
          <p>Utilizing prepared statements and modern security practices to ensure data integrity and protection against SQL injection attacks.</p>
        </div>
      </div>

      <div class="feature-item">
        <div class="feature-number">03</div>
        <div class="feature-content">
          <div class="feature-icon-small">
            <i class="fas fa-chart-bar"></i>
          </div>
          <h3>Results Viewing</h3>
          <p>Intuitive interface for students to view their academic performance with detailed breakdowns by subject and lecturer.</p>
        </div>
      </div>

      <div class="feature-item">
        <div class="feature-number">04</div>
        <div class="feature-content">
          <div class="feature-icon-small">
            <i class="fas fa-mobile-alt"></i>
          </div>
          <h3>Responsive Design</h3>
          <p>Fully responsive interface that works seamlessly across all devices - desktop, tablet, and mobile phones.</p>
        </div>
      </div>

      <div class="feature-item">
        <div class="feature-number">05</div>
        <div class="feature-content">
          <div class="feature-icon-small">
            <i class="fas fa-database"></i>
          </div>
          <h3>Database Management</h3>
          <p>Efficient MySQL database structure with proper relationships, constraints, and optimized queries for fast performance.</p>
        </div>
      </div>

      <div class="feature-item">
        <div class="feature-number">06</div>
        <div class="feature-content">
          <div class="feature-icon-small">
            <i class="fas fa-code"></i>
          </div>
          <h3>Clean Code</h3>
          <p>Well-structured, documented code following best practices and industry standards for maintainability and scalability.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Technology Stack -->
  <section class="tech-stack">
    <div class="section-header">
      <span class="section-badge">Technology</span>
      <h2 class="section-title">Built With Modern Tools</h2>
    </div>

    <div class="tech-grid">
      <div class="tech-card">
        <i class="fab fa-php"></i>
        <h3>PHP</h3>
        <p>Server-side scripting for dynamic content and database operations</p>
      </div>

      <div class="tech-card">
        <i class="fas fa-database"></i>
        <h3>MySQL</h3>
        <p>Robust relational database management system</p>
      </div>

      <div class="tech-card">
        <i class="fab fa-html5"></i>
        <h3>HTML5</h3>
        <p>Modern markup language for semantic structure</p>
      </div>

      <div class="tech-card">
        <i class="fab fa-css3-alt"></i>
        <h3>CSS3</h3>
        <p>Advanced styling with animations and transitions</p>
      </div>

      <div class="tech-card">
        <i class="fab fa-js"></i>
        <h3>JavaScript</h3>
        <p>Interactive features and enhanced user experience</p>
      </div>

      <div class="tech-card">
        <i class="fas fa-server"></i>
        <h3>WAMP/XAMPP</h3>
        <p>Local development server environment</p>
      </div>
    </div>
  </section>

  <!-- Project Info -->
  <section class="project-info">
    <div class="info-card">
      <i class="fas fa-graduation-cap"></i>
      <h3>Academic Project</h3>
      <p>Developed as part of MIT122 - Interactive Web Design and Development course</p>
    </div>

    <div class="info-card">
      <i class="fas fa-users"></i>
      <h3>Team Collaboration</h3>
      <p>Demonstrates effective teamwork and project management skills</p>
    </div>

    <div class="info-card">
      <i class="fas fa-rocket"></i>
      <h3>Future Ready</h3>
      <p>Scalable architecture ready for future enhancements and features</p>
    </div>
  </section>

</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-content">
      <div class="footer-col">
        <h3><i class="fas fa-graduation-cap"></i> Student Management</h3>
        <p>Excellence in Education Technology</p>
      </div>
      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Connect</h4>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Student Management System — MIT122 Project</p>
    </div>
  </div>
</footer>

<script src="assets/scripts.js"></script>
</body>
</html>