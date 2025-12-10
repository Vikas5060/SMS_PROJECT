<?php
include 'inc/db.php';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $student_number = $_POST['student_number'] ?? '';
    $course = $_POST['course'] ?? '';

    if ($name && $email && $student_number) {
        $stmt = $pdo->prepare('INSERT INTO students (name, email, student_number, course) VALUES (?, ?, ?, ?)');
        try {
            $stmt->execute([$name, $email, $student_number, $course]);
            $message = '🎉 Student registered successfully!';
            $messageType = 'success';
            // Clear form
            $_POST = array();
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $message = '⚠️ Student number or email already exists!';
            } else {
                $message = '❌ Error: ' . $e->getMessage();
            }
            $messageType = 'error';
        }
    } else {
        $message = '⚠️ Please fill all required fields.';
        $messageType = 'warning';
    }
}

// Get recent students
$recentStudents = $pdo->query('SELECT name, student_number, course, created_at FROM students ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register Student - SMS</title>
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
      <a href="register_student.php" class="nav-link active"><i class="fas fa-user-plus"></i> Register Student</a>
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

<section class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php"><i class="fas fa-home"></i> Home</a>
      <span>/</span>
      <span>Register Student</span>
    </div>
    <div class="page-header-content">
      <div class="header-icon-large">
        <i class="fas fa-user-graduate"></i>
      </div>
      <h1 class="page-title">Register New Student</h1>
      <p class="page-subtitle">Add a new student to the system with complete information</p>
    </div>
  </div>
</section>

<main class="container main-content">
  
  <?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible">
      <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : ($messageType === 'error' ? 'times-circle' : 'exclamation-triangle'); ?>"></i>
      <span><?php echo $message; ?></span>
      <button class="alert-close" onclick="this.parentElement.remove()">
        <i class="fas fa-times"></i>
      </button>
    </div>
  <?php endif; ?>

  <div class="registration-layout">
    
    <!-- Main Form -->
    <div class="form-section">
      <div class="form-card enhanced">
        <div class="form-progress">
          <div class="progress-step active">
            <div class="step-number">1</div>
            <span>Personal Info</span>
          </div>
          <div class="progress-line"></div>
          <div class="progress-step">
            <div class="step-number">2</div>
            <span>Academic Info</span>
          </div>
          <div class="progress-line"></div>
          <div class="progress-step">
            <div class="step-number">3</div>
            <span>Confirmation</span>
          </div>
        </div>

        <form method="post" class="modern-form" id="studentForm">
          
          <!-- Step 1: Personal Information -->
          <div class="form-step active" data-step="1">
            <div class="step-header">
              <h3><i class="fas fa-user"></i> Personal Information</h3>
              <p>Enter student's personal details</p>
            </div>

            <div class="form-row">
              <div class="form-group animated">
                <label for="name">
                  <i class="fas fa-user"></i> Full Name <span class="required">*</span>
                </label>
                <input 
                  type="text" 
                  id="name"
                  name="name" 
                  placeholder="Enter full name"
                  value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                  required
                >
                <small class="field-hint">Enter complete legal name</small>
              </div>

              <div class="form-group animated">
                <label for="email">
                  <i class="fas fa-envelope"></i> Email Address <span class="required">*</span>
                </label>
                <input 
                  type="email" 
                  id="email"
                  name="email" 
                  placeholder="student@example.com"
                  value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                  required
                >
                <small class="field-hint">University or personal email</small>
              </div>
            </div>

            <div class="form-actions">
              <button type="button" class="button button-primary" onclick="nextStep(2)">
                Next Step <i class="fas fa-arrow-right"></i>
              </button>
            </div>
          </div>

          <!-- Step 2: Academic Information -->
          <div class="form-step" data-step="2">
            <div class="step-header">
              <h3><i class="fas fa-book"></i> Academic Information</h3>
              <p>Enter student's academic details</p>
            </div>

            <div class="form-row">
              <div class="form-group animated">
                <label for="student_number">
                  <i class="fas fa-id-card"></i> Student Number <span class="required">*</span>
                </label>
                <input 
                  type="text" 
                  id="student_number"
                  name="student_number" 
                  placeholder="STU001"
                  value="<?php echo htmlspecialchars($_POST['student_number'] ?? ''); ?>"
                  required
                >
                <small class="field-hint">Unique identifier (e.g., STU001)</small>
              </div>

              <div class="form-group animated">
                <label for="course">
                  <i class="fas fa-graduation-cap"></i> Course/Program
                </label>
                <select id="course" name="course">
                  <option value="">-- Select Course --</option>
                  <option value="Computer Science">Computer Science</option>
                  <option value="Information Technology">Information Technology</option>
                  <option value="Software Engineering">Software Engineering</option>
                  <option value="Data Science">Data Science</option>
                  <option value="Cyber Security">Cyber Security</option>
                  <option value="Business Administration">Business Administration</option>
                  <option value="Engineering">Engineering</option>
                  <option value="Other">Other</option>
                </select>
                <small class="field-hint">Select student's program</small>
              </div>
            </div>

            <div class="form-actions">
              <button type="button" class="button button-secondary" onclick="prevStep(1)">
                <i class="fas fa-arrow-left"></i> Previous
              </button>
              <button type="button" class="button button-primary" onclick="nextStep(3)">
                Review <i class="fas fa-arrow-right"></i>
              </button>
            </div>
          </div>

          <!-- Step 3: Confirmation -->
          <div class="form-step" data-step="3">
            <div class="step-header">
              <h3><i class="fas fa-check-circle"></i> Review & Confirm</h3>
              <p>Please review the information before submitting</p>
            </div>

            <div class="review-card">
              <div class="review-section">
                <h4><i class="fas fa-user"></i> Personal Information</h4>
                <div class="review-item">
                  <span>Name:</span>
                  <strong id="review-name">-</strong>
                </div>
                <div class="review-item">
                  <span>Email:</span>
                  <strong id="review-email">-</strong>
                </div>
              </div>

              <div class="review-section">
                <h4><i class="fas fa-book"></i> Academic Information</h4>
                <div class="review-item">
                  <span>Student Number:</span>
                  <strong id="review-student-number">-</strong>
                </div>
                <div class="review-item">
                  <span>Course:</span>
                  <strong id="review-course">-</strong>
                </div>
              </div>
            </div>

            <div class="form-actions">
              <button type="button" class="button button-secondary" onclick="prevStep(2)">
                <i class="fas fa-arrow-left"></i> Back
              </button>
              <button type="submit" class="button button-success">
                <i class="fas fa-check"></i> Register Student
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar-section">
      
      <!-- Stats Card -->
      <div class="sidebar-card stats-card">
        <div class="card-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <h3>Registration Stats</h3>
        <div class="stat-grid">
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $total = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
              echo $total;
            ?></div>
            <div class="stat-label-small">Total Students</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $today = $pdo->query('SELECT COUNT(*) FROM students WHERE DATE(created_at) = CURDATE()')->fetchColumn();
              echo $today;
            ?></div>
            <div class="stat-label-small">Today</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $courses = $pdo->query('SELECT COUNT(DISTINCT course) FROM students WHERE course IS NOT NULL')->fetchColumn();
              echo $courses;
            ?></div>
            <div class="stat-label-small">Programs</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $week = $pdo->query('SELECT COUNT(*) FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)')->fetchColumn();
              echo $week;
            ?></div>
            <div class="stat-label-small">This Week</div>
          </div>
        </div>
      </div>

      <!-- Recent Students -->
      <div class="sidebar-card recent-card">
        <div class="card-header">
          <h3><i class="fas fa-history"></i> Recent Registrations</h3>
        </div>
        <div class="recent-list">
          <?php if (count($recentStudents) > 0): ?>
            <?php foreach ($recentStudents as $student): ?>
              <div class="recent-item">
                <div class="recent-avatar">
                  <i class="fas fa-user"></i>
                </div>
                <div class="recent-info">
                  <div class="recent-name"><?php echo htmlspecialchars($student['name']); ?></div>
                  <div class="recent-meta">
                    <span><?php echo htmlspecialchars($student['student_number']); ?></span>
                    <span><?php echo htmlspecialchars($student['course'] ?? 'N/A'); ?></span>
                  </div>
                  <div class="recent-time">
                    <i class="fas fa-clock"></i> 
                    <?php echo date('M d, Y', strtotime($student['created_at'])); ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="empty-recent">
              <i class="fas fa-inbox"></i>
              <p>No recent registrations</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Quick Tips -->
      <div class="sidebar-card tips-card">
        <div class="card-icon">
          <i class="fas fa-lightbulb"></i>
        </div>
        <h3>Quick Tips</h3>
        <ul class="tips-list-enhanced">
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Student numbers must be unique</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Use official email addresses</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Enter complete legal names</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Select correct program/course</span>
          </li>
        </ul>
      </div>

    </div>
  </div>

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
let currentStep = 1;

function nextStep(step) {
  // Validate current step
  const currentStepEl = document.querySelector(`.form-step[data-step="${currentStep}"]`);
  const inputs = currentStepEl.querySelectorAll('input[required], select[required]');
  let valid = true;
  
  inputs.forEach(input => {
    if (!input.value) {
      valid = false;
      input.style.borderColor = '#ef4444';
      setTimeout(() => input.style.borderColor = '', 2000);
    }
  });
  
  if (!valid) {
    alert('Please fill all required fields');
    return;
  }
  
  // Update review
  if (step === 3) {
    document.getElementById('review-name').textContent = document.getElementById('name').value;
    document.getElementById('review-email').textContent = document.getElementById('email').value;
    document.getElementById('review-student-number').textContent = document.getElementById('student_number').value;
    document.getElementById('review-course').textContent = document.getElementById('course').value || 'Not selected';
  }
  
  // Switch steps
  document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
  document.querySelectorAll('.progress-step').forEach(el => el.classList.remove('active'));
  
  document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
  for (let i = 1; i <= step; i++) {
    document.querySelectorAll('.progress-step')[i-1].classList.add('active');
  }
  
  currentStep = step;
  window.scrollTo({top: 0, behavior: 'smooth'});
}

function prevStep(step) {
  document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
  document.querySelectorAll('.progress-step').forEach(el => el.classList.remove('active'));
  
  document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
  for (let i = 1; i <= step; i++) {
    document.querySelectorAll('.progress-step')[i-1].classList.add('active');
  }
  
  currentStep = step;
  window.scrollTo({top: 0, behavior: 'smooth'});
}

// Real-time validation
document.querySelectorAll('input, select').forEach(el => {
  el.addEventListener('blur', function() {
    if (this.hasAttribute('required') && !this.value) {
      this.style.borderColor = '#ef4444';
    } else {
      this.style.borderColor = '#10b981';
    }
  });
  
  el.addEventListener('input', function() {
    this.style.borderColor = '';
  });
});
</script>
</body>
</html>