<?php
include 'inc/db.php';
$message = '';
$messageType = '';

// Fetch students and lecturers for dropdowns
$students = $pdo->query('SELECT id, name, student_number, course FROM students ORDER BY name')->fetchAll();
$lecturers = $pdo->query('SELECT id, name, department FROM lecturers ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $lecturer_id = $_POST['lecturer_id'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $marks = $_POST['marks'] ?? '';

    if ($student_id && $lecturer_id && $subject && is_numeric($marks)) {
        if ($marks >= 0 && $marks <= 100) {
            $stmt = $pdo->prepare('INSERT INTO marks (student_id, lecturer_id, subject, marks) VALUES (?, ?, ?, ?)');
            try {
                $stmt->execute([$student_id, $lecturer_id, $subject, $marks]);
                $message = '🎉 Marks recorded successfully!';
                $messageType = 'success';
                $_POST = array();
            } catch (PDOException $e) {
                $message = '❌ Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        } else {
            $message = '⚠️ Marks must be between 0 and 100';
            $messageType = 'warning';
        }
    } else {
        $message = '⚠️ Please fill all fields correctly.';
        $messageType = 'warning';
    }
}

// Get recent marks entries
$recentMarks = $pdo->query('
    SELECT m.subject, m.marks, s.name as student_name, l.name as lecturer_name, m.created_at
    FROM marks m
    JOIN students s ON m.student_id = s.id
    JOIN lecturers l ON m.lecturer_id = l.id
    ORDER BY m.created_at DESC
    LIMIT 5
')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Enter Marks - SMS</title>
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
      <a href="enter_marks.php" class="nav-link active"><i class="fas fa-pen"></i> Enter Marks</a>
      <a href="view_results.php" class="nav-link"><i class="fas fa-chart-line"></i> View Results</a>
      <a href="contact.php" class="nav-btn"><i class="fas fa-envelope"></i> Contact</a>
    </nav>

    <div class="mobile-menu-toggle" id="mobileMenuToggle">
      <i class="fas fa-bars"></i>
    </div>
  </div>
</header>

<section class="page-header marks-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php"><i class="fas fa-home"></i> Home</a>
      <span>/</span>
      <span>Enter Marks</span>
    </div>
    <div class="page-header-content">
      <div class="header-icon-large">
        <i class="fas fa-pen-fancy"></i>
      </div>
      <h1 class="page-title">Enter Student Marks</h1>
      <p class="page-subtitle">Record academic performance securely and efficiently</p>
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

  <div class="marks-layout">
    
    <!-- Main Form -->
    <div class="marks-form-section">
      <div class="form-card enhanced marks-card">
        
        <div class="marks-header">
          <div class="marks-icon">
            <i class="fas fa-clipboard-check"></i>
          </div>
          <div class="marks-title">
            <h2>Marks Entry Form</h2>
            <p>Enter student assessment scores</p>
          </div>
        </div>

        <form method="post" class="marks-form" id="marksForm">
          
          <!-- Student Selection -->
          <div class="form-block">
            <div class="block-header">
              <i class="fas fa-user-graduate"></i>
              <span>Student Information</span>
            </div>
            <div class="form-group animated">
              <label for="student_id">
                Select Student <span class="required">*</span>
              </label>
              <select name="student_id" id="student_id" required>
                <option value="">-- Choose a student --</option>
                <?php foreach ($students as $s): ?>
                  <option value="<?php echo $s['id']; ?>" 
                    data-name="<?php echo htmlspecialchars($s['name']); ?>"
                    data-number="<?php echo htmlspecialchars($s['student_number']); ?>"
                    data-course="<?php echo htmlspecialchars($s['course'] ?? ''); ?>">
                    <?php echo htmlspecialchars($s['name'].' ('.$s['student_number'].')'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="student-preview" id="studentPreview" style="display:none;">
                <div class="preview-avatar">
                  <i class="fas fa-user-circle"></i>
                </div>
                <div class="preview-details">
                  <strong id="studentName">-</strong>
                  <span id="studentNumber">-</span>
                  <span id="studentCourse">-</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Lecturer Selection -->
          <div class="form-block">
            <div class="block-header">
              <i class="fas fa-chalkboard-teacher"></i>
              <span>Lecturer Information</span>
            </div>
            <div class="form-group animated">
              <label for="lecturer_id">
                Select Lecturer <span class="required">*</span>
              </label>
              <select name="lecturer_id" id="lecturer_id" required>
                <option value="">-- Choose a lecturer --</option>
                <?php foreach ($lecturers as $l): ?>
                  <option value="<?php echo $l['id']; ?>"
                    data-name="<?php echo htmlspecialchars($l['name']); ?>"
                    data-dept="<?php echo htmlspecialchars($l['department'] ?? ''); ?>">
                    <?php echo htmlspecialchars($l['name'].' - '.$l['department']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="lecturer-preview" id="lecturerPreview" style="display:none;">
                <div class="preview-avatar lecturer-avatar-preview">
                  <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="preview-details">
                  <strong id="lecturerName">-</strong>
                  <span id="lecturerDept">-</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Assessment Details -->
          <div class="form-block">
            <div class="block-header">
              <i class="fas fa-book-open"></i>
              <span>Assessment Details</span>
            </div>
            <div class="form-row">
              <div class="form-group animated">
                <label for="subject">
                  Subject Name <span class="required">*</span>
                </label>
                <input 
                  type="text" 
                  id="subject"
                  name="subject" 
                  placeholder="e.g., Web Development"
                  list="subjects-list"
                  required
                >
                <datalist id="subjects-list">
                  <option value="Web Development">
                  <option value="Database Systems">
                  <option value="Data Structures">
                  <option value="Operating Systems">
                  <option value="Software Engineering">
                  <option value="Computer Networks">
                </datalist>
              </div>

              <div class="form-group animated">
                <label for="marks">
                  Marks Obtained <span class="required">*</span>
                </label>
                <div class="marks-input-wrapper">
                  <input 
                    type="number" 
                    id="marks"
                    name="marks" 
                    step="0.01"
                    min="0"
                    max="100"
                    placeholder="0.00"
                    required
                  >
                  <span class="marks-suffix">/ 100</span>
                </div>
                <div class="marks-slider-container">
                  <input type="range" id="marksSlider" min="0" max="100" step="0.5" value="0" class="marks-slider">
                </div>
              </div>
            </div>

            <!-- Grade Preview -->
            <div class="grade-preview" id="gradePreview">
              <div class="grade-circle" id="gradeCircle">
                <div class="grade-letter" id="gradeLetter">-</div>
                <div class="grade-percentage" id="gradePercentage">0%</div>
              </div>
              <div class="grade-info">
                <div class="grade-status" id="gradeStatus">Enter marks to see grade</div>
                <div class="grade-description" id="gradeDescription">-</div>
              </div>
            </div>
          </div>

          <!-- Summary -->
          <div class="entry-summary" id="entrySummary" style="display:none;">
            <div class="summary-title">
              <i class="fas fa-clipboard-list"></i>
              <span>Entry Summary</span>
            </div>
            <div class="summary-grid">
              <div class="summary-item">
                <span>Student:</span>
                <strong id="summaryStudent">-</strong>
              </div>
              <div class="summary-item">
                <span>Lecturer:</span>
                <strong id="summaryLecturer">-</strong>
              </div>
              <div class="summary-item">
                <span>Subject:</span>
                <strong id="summarySubject">-</strong>
              </div>
              <div class="summary-item">
                <span>Marks:</span>
                <strong id="summaryMarks">-</strong>
              </div>
            </div>
          </div>

          <div class="form-actions-enhanced">
            <button type="submit" class="button button-success button-large">
              <i class="fas fa-check-circle"></i> Submit Marks
            </button>
            <button type="reset" class="button button-outline button-large" onclick="resetForm()">
              <i class="fas fa-redo"></i> Reset Form
            </button>
          </div>

        </form>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="marks-sidebar">
      
      <!-- Stats -->
      <div class="sidebar-card stats-card marks-stats">
        <div class="card-icon success-gradient">
          <i class="fas fa-chart-line"></i>
        </div>
        <h3>Entry Statistics</h3>
        <div class="stat-grid">
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $total = $pdo->query('SELECT COUNT(*) FROM marks')->fetchColumn();
              echo $total;
            ?></div>
            <div class="stat-label-small">Total Entries</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $subjects = $pdo->query('SELECT COUNT(DISTINCT subject) FROM marks')->fetchColumn();
              echo $subjects;
            ?></div>
            <div class="stat-label-small">Subjects</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $today = $pdo->query('SELECT COUNT(*) FROM marks WHERE DATE(created_at) = CURDATE()')->fetchColumn();
              echo $today;
            ?></div>
            <div class="stat-label-small">Today</div>
          </div>
          <div class="stat-item-small">
            <div class="stat-number-small"><?php 
              $avg = $pdo->query('SELECT ROUND(AVG(marks), 1) FROM marks')->fetchColumn();
              echo $avg ?? 0;
            ?>%</div>
            <div class="stat-label-small">Average</div>
          </div>
        </div>
      </div>

      <!-- Recent Entries -->
      <div class="sidebar-card recent-card">
        <div class="card-header">
          <h3><i class="fas fa-history"></i> Recent Entries</h3>
        </div>
        <div class="recent-list">
          <?php if (count($recentMarks) > 0): ?>
            <?php foreach ($recentMarks as $mark): ?>
              <div class="recent-marks-item">
                <div class="marks-badge-small <?php echo $mark['marks'] >= 70 ? 'excellent' : ($mark['marks'] >= 50 ? 'good' : 'poor'); ?>">
                  <?php echo $mark['marks']; ?>%
                </div>
                <div class="marks-details">
                  <div class="marks-student"><?php echo htmlspecialchars(substr($mark['student_name'], 0, 20)); ?></div>
                  <div class="marks-subject"><?php echo htmlspecialchars($mark['subject']); ?></div>
                  <div class="marks-meta">
                    <span><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars(substr($mark['lecturer_name'], 0, 15)); ?></span>
                    <span><i class="fas fa-clock"></i> <?php echo date('M d', strtotime($mark['created_at'])); ?></span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="empty-recent">
              <i class="fas fa-inbox"></i>
              <p>No entries yet</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Guidelines -->
      <div class="sidebar-card guidelines-card">
        <div class="card-icon">
          <i class="fas fa-info-circle"></i>
        </div>
        <h3>Entry Guidelines</h3>
        <ul class="tips-list-enhanced">
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Marks: 0-100 range</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Use decimals for precision</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Verify student selection</span>
          </li>
          <li>
            <i class="fas fa-check-circle"></i>
            <span>Check subject spelling</span>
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
// Student preview
document.getElementById('student_id').addEventListener('change', function() {
  const option = this.options[this.selectedIndex];
  const preview = document.getElementById('studentPreview');
  
  if (this.value) {
    document.getElementById('studentName').textContent = option.dataset.name;
    document.getElementById('studentNumber').textContent = option.dataset.number;
    document.getElementById('studentCourse').textContent = option.dataset.course || 'N/A';
    preview.style.display = 'flex';
  } else {
    preview.style.display = 'none';
  }
  updateSummary();
});

// Lecturer preview
document.getElementById('lecturer_id').addEventListener('change', function() {
  const option = this.options[this.selectedIndex];
  const preview = document.getElementById('lecturerPreview');
  
  if (this.value) {
    document.getElementById('lecturerName').textContent = option.dataset.name;
    document.getElementById('lecturerDept').textContent = option.dataset.dept || 'N/A';
    preview.style.display = 'flex';
  } else {
    preview.style.display = 'none';
  }
  updateSummary();
});

// Marks and grade calculation
const marksInput = document.getElementById('marks');
const marksSlider = document.getElementById('marksSlider');

function updateGrade(marks) {
  const circle = document.getElementById('gradeCircle');
  const letter = document.getElementById('gradeLetter');
  const percentage = document.getElementById('gradePercentage');
  const status = document.getElementById('gradeStatus');
  const description = document.getElementById('gradeDescription');
  
  let grade, gradeStatus, gradeDesc, color;
  
  if (marks >= 90) {
    grade = 'A+';
    gradeStatus = 'Excellent';
    gradeDesc = 'Outstanding performance';
    color = '#10b981';
  } else if (marks >= 80) {
    grade = 'A';
    gradeStatus = 'Very Good';
    gradeDesc = 'Very good performance';
    color = '#10b981';
  } else if (marks >= 70) {
    grade = 'B';
    gradeStatus = 'Good';
    gradeDesc = 'Good performance';
    color = '#3b82f6';
  } else if (marks >= 60) {
    grade = 'C';
    gradeStatus = 'Satisfactory';
    gradeDesc = 'Satisfactory performance';
    color = '#f59e0b';
  } else if (marks >= 50) {
    grade = 'D';
    gradeStatus = 'Pass';
    gradeDesc = 'Needs improvement';
    color = '#f59e0b';
  } else {
    grade = 'F';
    gradeStatus = 'Fail';
    gradeDesc = 'Below standard';
    color = '#ef4444';
  }
  
  letter.textContent = grade;
  percentage.textContent = marks + '%';
  status.textContent = gradeStatus;
  description.textContent = gradeDesc;
  circle.style.borderColor = color;
  letter.style.color = color;
  
  updateSummary();
}

marksInput.addEventListener('input', function() {
  const value = parseFloat(this.value) || 0;
  marksSlider.value = value;
  if (value >= 0 && value <= 100) {
    updateGrade(value);
  }
});

marksSlider.addEventListener('input', function() {
  marksInput.value = this.value;
  updateGrade(parseFloat(this.value));
});

// Update summary
function updateSummary() {
  const studentSelect = document.getElementById('student_id');
  const lecturerSelect = document.getElementById('lecturer_id');
  const subject = document.getElementById('subject').value;
  const marks = document.getElementById('marks').value;
  
  if (studentSelect.value && lecturerSelect.value && subject && marks) {
    const studentName = studentSelect.options[studentSelect.selectedIndex].dataset.name;
    const lecturerName = lecturerSelect.options[lecturerSelect.selectedIndex].dataset.name;
    
    document.getElementById('summaryStudent').textContent = studentName;
    document.getElementById('summaryLecturer').textContent = lecturerName;
    document.getElementById('summarySubject').textContent = subject;
    document.getElementById('summaryMarks').textContent = marks + '%';
    document.getElementById('entrySummary').style.display = 'block';
  }
}

document.getElementById('subject').addEventListener('input', updateSummary);

function resetForm() {
  setTimeout(() => {
    document.getElementById('studentPreview').style.display = 'none';
    document.getElementById('lecturerPreview').style.display = 'none';
    document.getElementById('entrySummary').style.display = 'none';
    document.getElementById('gradeLetter').textContent = '-';
    document.getElementById('gradePercentage').textContent = '0%';
    document.getElementById('gradeStatus').textContent = 'Enter marks to see grade';
    document.getElementById('gradeDescription').textContent = '-';
  }, 100);
}
</script>
</body>
</html>