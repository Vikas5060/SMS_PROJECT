<?php
$conn = new mysqli("localhost", "root", "", "sms_db");

$total_students  = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];
$total_lecturers = $conn->query("SELECT COUNT(*) AS total FROM lecturers")->fetch_assoc()['total'];

// Example success rate calculation
$success_rate = 95; 
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student Management System</title>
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
      <a href="index.php" class="nav-link active"><i class="fas fa-home"></i> Home</a>
      <a href="about.php" class="nav-link"><i class="fas fa-info-circle"></i> About</a>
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

<!-- Hero Section with Gradient Background -->
<section class="hero-section">
  <div class="hero-background">
    <div class="hero-shape shape-1"></div>
    <div class="hero-shape shape-2"></div>
    <div class="hero-shape shape-3"></div>
  </div>
  
  <div class="container">
    <div class="hero-content">
      <div class="hero-badge">
        <i class="fas fa-star"></i>
        <span>Premium Education Platform</span>
      </div>
      
      <h2 class="hero-title">
        Smart Student & Academic <span class="gradient-text">Management System</span>
      </h2>
      
      <p class="hero-description">
        A fast, secure and responsive web system that helps manage students, lecturers 
        and academic results using modern web technologies. Experience seamless education management.
      </p>

     <div class="hero-stats">

  <div class="stat-item">
    <div class="stat-number" data-target="<?= $total_students ?>">
      <?= $total_students ?>
    </div>
    <div class="stat-label">Students</div>
  </div>

  <div class="stat-item">
    <div class="stat-number" data-target="<?= $total_lecturers ?>">
      <?= $total_lecturers ?>
    </div>
    <div class="stat-label">Lecturers</div>
  </div>

  <div class="stat-item">
    <div class="stat-number" data-target="<?= $success_rate ?>">
      <?= $success_rate ?>%
    </div>
    <div class="stat-label">Success Rate</div>
  </div>

</div>

      <div class="cta-buttons">
        <a class="button button-primary" href="register_student.php">
          <i class="fas fa-plus-circle"></i>
          Register a Student
        </a>
        <a class="button button-secondary" href="view_results.php">
          <i class="fas fa-eye"></i>
          View Results
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="features-section">
  <div class="container">
    
    <div class="section-header">
      <span class="section-badge">Our Features</span>
      <h2 class="section-title">Everything You Need in One Place</h2>
      <p class="section-description">Comprehensive tools for modern education management</p>
    </div>

    <div class="features-grid">
      
      <div class="feature-card card-1">
        <div class="feature-icon">
          <i class="fas fa-user-graduate"></i>
        </div>
        <h3>Student Records</h3>
        <p>Easily create, update and manage student profiles using unique student numbers. Track academic progress efficiently.</p>
        <a href="register_student.php" class="feature-link">
          Learn More <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card card-2">
        <div class="feature-icon">
          <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <h3>Lecturer Management</h3>
        <p>Register lecturers and securely assign and manage student marks. Streamline the teaching process.</p>
        <a href="register_lecturer.php" class="feature-link">
          Learn More <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card card-3">
        <div class="feature-icon">
          <i class="fas fa-chart-bar"></i>
        </div>
        <h3>Marks & Results</h3>
        <p>Enter marks safely and allow students to access results through a clean interface. Real-time updates.</p>
        <a href="enter_marks.php" class="feature-link">
          Learn More <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card card-4">
        <div class="feature-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Secure System</h3>
        <p>Built with security in mind using prepared statements and modern PHP practices. Your data is safe.</p>
        <a href="about.php" class="feature-link">
          Learn More <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card card-5">
        <div class="feature-icon">
          <i class="fas fa-mobile-alt"></i>
        </div>
        <h3>Responsive Design</h3>
        <p>Access from any device - desktop, tablet, or mobile. Beautiful interface that works everywhere.</p>
        <a href="about.php" class="feature-link">
          Learn More <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card card-6">
        <div class="feature-icon">
          <i class="fas fa-clock"></i>
        </div>
        <h3>Real-Time Updates</h3>
        <p>Get instant notifications and updates. Stay connected with the latest academic information.</p>
        <a href="view_results.php" class="feature-link">
          Learn More <i class="fas fa-arrow-right"></i>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content">
      <h2>Ready to Transform Your Education Management?</h2>
      <p>Join hundreds of institutions already using our platform</p>
      <a href="contact.php" class="button button-large">
        <i class="fas fa-rocket"></i>
        Get Started Today
      </a>
    </div>
  </div>
</section>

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