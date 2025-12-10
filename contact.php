<?php include 'inc/db.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contact - Student Management System</title>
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
      <a href="about.php" class="nav-link"><i class="fas fa-info-circle"></i> About</a>
      <a href="register_student.php" class="nav-link"><i class="fas fa-user-plus"></i> Register Student</a>
      <a href="register_lecturer.php" class="nav-link"><i class="fas fa-chalkboard-teacher"></i> Register Lecturer</a>
      <a href="enter_marks.php" class="nav-link"><i class="fas fa-pen"></i> Enter Marks</a>
      <a href="view_results.php" class="nav-link"><i class="fas fa-chart-line"></i> View Results</a>
      <a href="contact.php" class="nav-btn active"><i class="fas fa-envelope"></i> Contact</a>
    </nav>

    <div class="mobile-menu-toggle" id="mobileMenuToggle">
      <i class="fas fa-bars"></i>
    </div>
  </div>
</header>

<section class="page-header">
  <div class="container">
    <div class="page-header-content">
      <h1 class="page-title"><i class="fas fa-envelope"></i> Get In Touch</h1>
      <p class="page-subtitle">We'd love to hear from you</p>
    </div>
  </div>
</section>

<main class="container main-content">
  
  <div class="contact-wrapper">
    
    <!-- Contact Form -->
    <div class="contact-form-section">
      <div class="form-card">
        <div class="form-header">
          <div class="form-icon contact-icon">
            <i class="fas fa-paper-plane"></i>
          </div>
          <h2>Send Us a Message</h2>
          <p>Have questions? We're here to help!</p>
        </div>

        <form class="modern-form" onsubmit="event.preventDefault(); handleContactSubmit();">
          
          <div class="form-row">
            <div class="form-group">
              <label for="name">
                <i class="fas fa-user"></i> Your Name <span class="required">*</span>
              </label>
              <input 
                type="text" 
                id="name"
                name="name" 
                placeholder="John Doe"
                required
              >
            </div>

            <div class="form-group">
              <label for="email">
                <i class="fas fa-envelope"></i> Email Address <span class="required">*</span>
              </label>
              <input 
                type="email" 
                id="email"
                name="email" 
                placeholder="john@example.com"
                required
              >
            </div>
          </div>

          <div class="form-row">
            <div class="form-group full-width">
              <label for="subject">
                <i class="fas fa-tag"></i> Subject <span class="required">*</span>
              </label>
              <input 
                type="text" 
                id="subject"
                name="subject" 
                placeholder="What is this regarding?"
                required
              >
            </div>
          </div>

          <div class="form-row">
            <div class="form-group full-width">
              <label for="message">
                <i class="fas fa-comment"></i> Message <span class="required">*</span>
              </label>
              <textarea 
                id="message"
                name="message" 
                rows="6"
                placeholder="Tell us how we can help you..."
                required
              ></textarea>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="button button-primary">
              <i class="fas fa-paper-plane"></i> Send Message
            </button>
            <button type="reset" class="button button-secondary">
              <i class="fas fa-redo"></i> Clear Form
            </button>
          </div>
        </form>

        <div class="form-info">
          <i class="fas fa-info-circle"></i>
          <p>This is a demo form. In production, configure backend to send messages.</p>
        </div>
      </div>
    </div>

    <!-- Contact Information -->
    <div class="contact-info-section">
      
      <div class="info-card">
        <div class="info-icon">
          <i class="fas fa-map-marker-alt"></i>
        </div>
        <h3>Visit Us</h3>
        <p>Pokhara University Campus<br>Pokhara, Nepal<br>Province 4</p>
      </div>

      <div class="info-card">
        <div class="info-icon">
          <i class="fas fa-phone-alt"></i>
        </div>
        <h3>Call Us</h3>
        <p>+977-61-123456<br>+977-61-789012<br>Mon-Fri, 9AM-5PM</p>
      </div>

      <div class="info-card">
        <div class="info-icon">
          <i class="fas fa-envelope"></i>
        </div>
        <h3>Email Us</h3>
        <p>info@sms.edu.np<br>support@sms.edu.np<br>admin@sms.edu.np</p>
      </div>

      <div class="info-card">
        <div class="info-icon">
          <i class="fas fa-clock"></i>
        </div>
        <h3>Office Hours</h3>
        <p>Monday - Friday: 9:00 AM - 5:00 PM<br>Saturday: 10:00 AM - 3:00 PM<br>Sunday: Closed</p>
      </div>

      <!-- Social Media -->
      <div class="social-card">
        <h3>Follow Us</h3>
        <div class="social-links-large">
          <a href="#" class="social-link facebook">
            <i class="fab fa-facebook-f"></i>
            <span>Facebook</span>
          </a>
          <a href="#" class="social-link twitter">
            <i class="fab fa-twitter"></i>
            <span>Twitter</span>
          </a>
          <a href="#" class="social-link linkedin">
            <i class="fab fa-linkedin-in"></i>
            <span>LinkedIn</span>
          </a>
          <a href="#" class="social-link instagram">
            <i class="fab fa-instagram"></i>
            <span>Instagram</span>
          </a>
        </div>
      </div>

    </div>
  </div>

  <!-- FAQ Section -->
  <section class="faq-section">
    <div class="section-header">
      <span class="section-badge">FAQ</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
    </div>

    <div class="faq-grid">
      
      <div class="faq-item">
        <div class="faq-question">
          <i class="fas fa-question-circle"></i>
          <h3>How do I register a new student?</h3>
        </div>
        <p class="faq-answer">Navigate to the "Register Student" page, fill in the required information including name, email, student number, and course, then click submit.</p>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <i class="fas fa-question-circle"></i>
          <h3>How secure is the marks entry system?</h3>
        </div>
        <p class="faq-answer">We use prepared statements and modern security practices to protect against SQL injection and ensure data integrity.</p>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <i class="fas fa-question-circle"></i>
          <h3>Can students view their results online?</h3>
        </div>
        <p class="faq-answer">Yes, students can view their results by selecting their name from the "View Results" page. All marks and grades are displayed with detailed breakdowns.</p>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <i class="fas fa-question-circle"></i>
          <h3>Is the system mobile-friendly?</h3>
        </div>
        <p class="faq-answer">Absolutely! Our system features a fully responsive design that works seamlessly on desktops, tablets, and mobile devices.</p>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <i class="fas fa-question-circle"></i>
          <h3>What technologies power this system?</h3>
        </div>
        <p class="faq-answer">Built with PHP, MySQL, HTML5, CSS3, and JavaScript, running on WAMP/XAMPP server environment.</p>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <i class="fas fa-question-circle"></i>
          <h3>How can I get technical support?</h3>
        </div>
        <p class="faq-answer">Contact us via the form above, email support@sms.edu.np, or call our helpline during office hours.</p>
      </div>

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
<script>
function handleContactSubmit() {
  const button = event.target.querySelector('button[type="submit"]');
  const originalText = button.innerHTML;
  
  // Show loading state
  button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
  button.disabled = true;
  
  // Simulate sending (replace with actual backend logic)
  setTimeout(() => {
    // Show success message
    const alert = document.createElement('div');
    alert.className = 'alert alert-success';
    alert.innerHTML = '<i class="fas fa-check-circle"></i> Message sent successfully! We\'ll get back to you soon.';
    
    const form = event.target;
    form.parentElement.insertBefore(alert, form);
    
    // Reset form
    form.reset();
    button.innerHTML = originalText;
    button.disabled = false;
    
    // Remove alert after 5 seconds
    setTimeout(() => alert.remove(), 5000);
  }, 1500);
}
</script>
</body>
</html>