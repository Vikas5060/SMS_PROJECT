<?php
include 'inc/db.php';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $department = $_POST['department'] ?? '';

    if ($name && $email) {
        $stmt = $pdo->prepare('INSERT INTO lecturers (name, email, department) VALUES (?, ?, ?)');
        try {
            $stmt->execute([$name, $email, $department]);
            $message = '🎉 Lecturer registered successfully!';
            $messageType = 'success';
            $_POST = array();
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $message = '⚠️ Email already exists!';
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

$recentLecturers = $pdo->query('SELECT name, email, department, created_at FROM lecturers ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register Lecturer - SMS</title>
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
      <a href="register_lecturer.php" class="nav-link active"><i class="fas fa-chalkboard-teacher"></i> Register Lecturer</a>
      <a href="enter_marks.php" class="nav-link"><i class="fas fa-pen"></i> Enter Marks</a>
      <a href="view_results.php" class="nav-link"><i class="fas fa-chart-line"></i> View Results</a>
      <a href="contact.php" class="nav-btn"><i class="fas fa-envelope"></i> Contact</a>
    </nav>

    <div class="mobile-menu-toggle" id="mobileMenuToggle">
      <i class="fas fa-bars"></i>
    </div>
  </div>
</header>

<section class="page-header lecturer-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php"><i class="fas fa-home"></i> Home</a>
      <span>/</span>
      <span>Register Lecturer</span>
    </div>
    <div class="page-header-content">
      <div class="header-icon-large">
        <i class="fas fa-chalkboard-teacher"></i>
      </div>
      <h1 class="page-title">Register New Lecturer</h1>
      <p class="page-subtitle">Add teaching faculty to the system</p>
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
      <div class="form-card enhanced lecturer-form">
        
        <div class="form-header-enhanced">
          <div class="form-icon-large lecturer-gradient">
            <i class="fas fa-user-tie"></i>
          </div>
          <h2>Lecturer Registration Form</h2>
          <p>Complete the form below to register a new lecturer</p>
        </div>

        <form method="post" class="modern-form" id="lecturerForm">
          
          <div class="form-section-group">
            <div class="section-title">
              <i class="fas fa-user-circle"></i>
              <h3>Personal Information</h3>
            </div>

            <div class="form-row">
              <div class="form-group full-width animated">
                <label for="name">
                  <i class="fas fa-user"></i> Full Name <span class="required">*</span>
                </label>
                <div class="input-with-icon">
                  <i class="fas fa-user input-icon"></i>
                  <input 
                    type="text" 
                    id="name"
                    name="name" 
                    placeholder="Dr. John Smith"
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    required
                  >
                </div>
                <small class="field-hint">Include titles (Dr., Prof., etc.)</small>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group full-width animated">
                <label for="email">
                  <i class="fas fa-envelope"></i> Email Address <span class="required">*</span>
                </label>
                <div class="input-with-icon">
                  <i class="fas fa-envelope input-icon"></i>
                  <input 
                    type="email" 
                    id="email"
                    name="email" 
                    placeholder="john.smith@university.edu"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                  >
                </div>
                <small class="field-hint">Official university email</small>
              </div>
            </div>
          </div>

          <div class="form-section-group">
            <div class="section-title">
              <i class="fas fa-building"></i>
              <h3>Department Information</h3>
            </div>

            <div class="form-row">
              <div class="form-group full-width animated">
                <label for="department">
                  <i class="fas fa-building"></i> Department/Faculty
                </label>
                <div class="input-with-icon">
                  <i class="fas fa-building input-icon"></i>
                  <select id="department" name="department">
                    <option value="">-- Select Department --</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Information Technology">Information Technology</option>
                    <option value="Software Engineering">Software Engineering</option>
                    <option value="Mathematics">Mathematics</option>
                    <option value="Physics">Physics</option>
                    <option value="Business Administration">Business Administration</option>
                    <option value="Engineering">Engineering</option>
                    <option value="Arts & Humanities">Arts & Humanities</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
                <small class="field-hint">Primary teaching department</small>
              </div>
            </div>
          </div>

          <div class="form-preview-box">
            <div class="preview-title">
              <i class="fas fa-eye"></i>
              <span>Registration Preview</span>
            </div>
            <div class="preview-grid">
              <div class="preview-field">
                <span class="preview-label">Name:</span>
                <strong id="preview-name">-</strong>
              </div>
              <div class="preview-field">
                <span class="preview-label">Email:</span>
                <strong id="preview-email">-</strong>
              </div>
              <div class="preview-field">
                <span class="preview-label">Department:</span>
                <strong id="preview-dept">-</strong>
              </div>
            </div>
          </div>

          <div class="form-actions-enhanced">
            <button type="submit" class="button button-success button-large">
              <i class="fas fa-check-circle"></i> Register Lecturer
            </button>
            <button type="reset" class="button button-outline button-large" onclick="clearPreview()">
              <i class="fas fa-redo"></i> Reset Form
            </button>
          </div>

        </form>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar-section">
      
      <!-- Stats Card -->
      <div class="sidebar-card stats-card lecturer-stats">
        <div class="card-icon lecturer-gradient">
          <i class="fas fa-users"></i>
        </div>
        <h3>Faculty Overview</h3>
        <div class="stat-grid">
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $total = $pdo->query('SELECT COUNT(*) FROM lecturers')->fetchColumn();
              echo $total;
            ?></div>
            <div class="stat-label-small">Total Lecturers</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $depts = $pdo->query('SELECT COUNT(DISTINCT department) FROM lecturers WHERE department IS NOT NULL')->fetchColumn();
              echo $depts;
            ?></div>
            <div class="stat-label-small">Departments</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $today = $pdo->query('SELECT COUNT(*) FROM lecturers WHERE DATE(created_at) = CURDATE()')->fetchColumn();
              echo $today;
            ?></div>
            <div class="stat-label-small">Today</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $marks = $pdo->query('SELECT COUNT(DISTINCT lecturer_id) FROM marks')->fetchColumn();
              echo $marks;
            ?></div>
            <div class="stat-label-small">Active</div>
          </div>
        </div>
      </div>

      <!-- Recent Lecturers -->
      <div class="sidebar-card recent-card">
        <div class="card-header">
          <h3><i class="fas fa-clock"></i> Recent Registrations</h3>
        </div>
        <div class="recent-list">
          <?php if (count($recentLecturers) > 0): ?>
            <?php foreach ($recentLecturers as $lecturer): ?>
              <div class="recent-item lecturer-item">
                <div class="recent-avatar lecturer-avatar">
                  <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="recent-info">
                  <div class="recent-name"><?php echo htmlspecialchars($lecturer['name']); ?></div>
                  <div class="recent-meta">
                    <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars(substr($lecturer['email'], 0, 20)); ?></span>
                  </div>
                  <div class="recent-meta">
                    <span><i class="fas fa-building"></i> <?php echo htmlspecialchars($lecturer['department'] ?? 'N/A'); ?></span>
                  </div>
                  <div class="recent-time">
                    <i class="fas fa-clock"></i> 
                    <?php echo date('M d, Y', strtotime($lecturer['created_at'])); ?>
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

      <!-- Benefits Card -->
      <div class="sidebar-card benefits-card">
        <div class="card-icon success-gradient">
          <i class="fas fa-award"></i>
        </div>
        <h3>Lecturer Benefits</h3>
        <ul class="benefits-list">
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Secure marks entry system</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Student performance tracking</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Department analytics</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Easy grade management</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Real-time reporting</span>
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
// Live preview
function updatePreview() {
  const name = document.getElementById('name').value || '-';
  const email = document.getElementById('email').value || '-';
  const dept = document.getElementById('department').value || '-';
  
  document.getElementById('preview-name').textContent = name;
  document.getElementById('preview-email').textContent = email;
  document.getElementById('preview-dept').textContent = dept;
}

function clearPreview() {
  setTimeout(() => {
    document.getElementById('preview-name').textContent = '-';
    document.getElementById('preview-email').textContent = '-';
    document.getElementById('preview-dept').textContent = '-';
  }, 100);
}

document.getElementById('name').addEventListener('input', updatePreview);
document.getElementById('email').addEventListener('input', updatePreview);
document.getElementById('department').addEventListener('change', updatePreview);

// Enhanced validation
document.querySelectorAll('input, select').forEach(el => {
  el.addEventListener('blur', function() {
    if (this.hasAttribute('required') && !this.value) {
      this.parentElement.classList.add('error');
    } else {
      this.parentElement.classList.remove('error');
      this.parentElement.classList.add('success');
    }
  });
  
  el.addEventListener('input', function() {
    this.parentElement.classList.remove('error', 'success');
  });
});
</script>
</body>
</html>