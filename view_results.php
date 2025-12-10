<?php
include 'inc/db.php';
$student_id = $_GET['student_id'] ?? '';
$students = $pdo->query('SELECT id, name, student_number, course FROM students ORDER BY name')->fetchAll();
$results = [];
$studentInfo = null;
$average = 0;
$totalMarks = 0;

if ($student_id) {
    // Get student info
    $stmt = $pdo->prepare('SELECT name, student_number, course, email, created_at FROM students WHERE id = ?');
    $stmt->execute([$student_id]);
    $studentInfo = $stmt->fetch();

    // Get marks
    $stmt = $pdo->prepare('
        SELECT m.id, m.subject, m.marks, l.name AS lecturer_name, l.department, m.created_at
        FROM marks m
        LEFT JOIN lecturers l ON m.lecturer_id = l.id
        WHERE m.student_id = ?
        ORDER BY m.created_at DESC
    ');
    $stmt->execute([$student_id]);
    $results = $stmt->fetchAll();

    // Calculate statistics
    if (count($results) > 0) {
        $totalMarks = array_sum(array_column($results, 'marks'));
        $average = $totalMarks / count($results);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>View Results - SMS</title>
  <link rel="stylesheet" href="assets/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
  @media print {
    .site-header, .site-footer, .results-selector, .print-hide { display: none !important; }
    .student-info-card { page-break-after: avoid; }
  }
  </style>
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
      <a href="view_results.php" class="nav-link active"><i class="fas fa-chart-line"></i> View Results</a>
      <a href="contact.php" class="nav-btn"><i class="fas fa-envelope"></i> Contact</a>
    </nav>

    <div class="mobile-menu-toggle" id="mobileMenuToggle">
      <i class="fas fa-bars"></i>
    </div>
  </div>
</header>

<section class="page-header results-header">
  <div class="container">
    <div class="breadcrumb print-hide">
      <a href="index.php"><i class="fas fa-home"></i> Home</a>
      <span>/</span>
      <span>View Results</span>
    </div>
    <div class="page-header-content">
      <div class="header-icon-large">
        <i class="fas fa-chart-bar"></i>
      </div>
      <h1 class="page-title">Student Academic Results</h1>
      <p class="page-subtitle">View comprehensive performance reports</p>
    </div>
  </div>
</section>

<main class="container main-content">
  
  <!-- Student Selection -->
  <div class="results-selector print-hide">
    <form method="get" class="selector-form-enhanced">
      <div class="selector-wrapper">
        <div class="selector-icon">
          <i class="fas fa-search"></i>
        </div>
        <div class="selector-input">
          <label for="student_id">Select Student to View Results</label>
          <select name="student_id" id="student_id" onchange="this.form.submit()">
            <option value="">-- Choose a student --</option>
            <?php foreach ($students as $s): ?>
              <option value="<?php echo $s['id']; ?>" <?php if($s['id']==$student_id) echo 'selected'; ?>>
                <?php echo htmlspecialchars($s['name'].' ('.$s['student_number'].') - '.$s['course']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </form>
  </div>

  <?php if ($studentInfo): ?>
    
    <!-- Student Profile Card -->
    <div class="student-profile-card">
      <div class="profile-header">
        <div class="profile-avatar-large">
          <i class="fas fa-user-circle"></i>
        </div>
        <div class="profile-info">
          <h2><?php echo htmlspecialchars($studentInfo['name']); ?></h2>
          <div class="profile-meta">
            <span><i class="fas fa-id-card"></i> <?php echo htmlspecialchars($studentInfo['student_number']); ?></span>
            <span><i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($studentInfo['course'] ?? 'N/A'); ?></span>
            <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($studentInfo['email']); ?></span>
            <span><i class="fas fa-calendar-alt"></i> Enrolled: <?php echo date('M Y', strtotime($studentInfo['created_at'])); ?></span>
          </div>
        </div>
        <button onclick="window.print()" class="button button-primary print-hide">
          <i class="fas fa-print"></i> Print Report
        </button>
      </div>

      <!-- Performance Overview -->
      <div class="performance-overview">
        <div class="performance-card">
          <div class="perf-icon">
            <i class="fas fa-book-open"></i>
          </div>
          <div class="perf-content">
            <div class="perf-value"><?php echo count($results); ?></div>
            <div class="perf-label">Subjects Taken</div>
          </div>
        </div>

        <div class="performance-card highlight">
          <div class="perf-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <div class="perf-content">
            <div class="perf-value"><?php echo number_format($average, 1); ?>%</div>
            <div class="perf-label">Overall Average</div>
          </div>
        </div>

        <div class="performance-card">
          <div class="perf-icon">
            <i class="fas fa-award"></i>
          </div>
          <div class="perf-content">
            <div class="perf-value">
              <?php 
              if ($average >= 90) echo 'A+';
              elseif ($average >= 80) echo 'A';
              elseif ($average >= 70) echo 'B';
              elseif ($average >= 60) echo 'C';
              elseif ($average >= 50) echo 'D';
              else echo 'F';
              ?>
            </div>
            <div class="perf-label">Overall Grade</div>
          </div>
        </div>

        <div class="performance-card">
          <div class="perf-icon">
            <i class="fas fa-trophy"></i>
          </div>
          <div class="perf-content">
            <div class="perf-value"><?php 
              $highest = count($results) > 0 ? max(array_column($results, 'marks')) : 0;
              echo number_format($highest, 1);
            ?>%</div>
            <div class="perf-label">Highest Score</div>
          </div>
        </div>
      </div>
    </div>

    <?php if ($results): ?>
      
      <!-- Results Table -->
      <div class="results-display-section">
        <div class="section-header-inline">
          <h3><i class="fas fa-list-alt"></i> Academic Performance Details</h3>
          <div class="header-actions print-hide">
            <span class="results-count"><?php echo count($results); ?> subjects</span>
          </div>
        </div>
        
        <div class="results-table-wrapper">
          <table class="modern-results-table">
            <thead>
              <tr>
                <th><i class="fas fa-hashtag"></i> #</th>
                <th><i class="fas fa-book"></i> Subject</th>
                <th><i class="fas fa-percentage"></i> Marks</th>
                <th><i class="fas fa-award"></i> Grade</th>
                <th><i class="fas fa-chalkboard-teacher"></i> Lecturer</th>
                <th class="print-hide"><i class="fas fa-building"></i> Department</th>
                <th class="print-hide"><i class="fas fa-calendar"></i> Date</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $index = 1;
              foreach ($results as $r): 
                $mark = floatval($r['marks']);
                if ($mark >= 90) { $grade = 'A+'; $gradeClass = 'grade-a-plus'; }
                elseif ($mark >= 80) { $grade = 'A'; $gradeClass = 'grade-a'; }
                elseif ($mark >= 70) { $grade = 'B'; $gradeClass = 'grade-b'; }
                elseif ($mark >= 60) { $grade = 'C'; $gradeClass = 'grade-c'; }
                elseif ($mark >= 50) { $grade = 'D'; $gradeClass = 'grade-d'; }
                else { $grade = 'F'; $gradeClass = 'grade-f'; }
              ?>
                <tr>
                  <td><div class="row-number"><?php echo $index++; ?></div></td>
                  <td><strong class="subject-name"><?php echo htmlspecialchars($r['subject']); ?></strong></td>
                  <td>
                    <div class="marks-display">
                      <div class="marks-bar" style="width: <?php echo $mark; ?>%"></div>
                      <span class="marks-value"><?php echo number_format($mark, 1); ?>%</span>
                    </div>
                  </td>
                  <td><span class="grade-pill <?php echo $gradeClass; ?>"><?php echo $grade; ?></span></td>
                  <td><?php echo htmlspecialchars($r['lecturer_name']); ?></td>
                  <td class="print-hide"><?php echo htmlspecialchars($r['department'] ?? 'N/A'); ?></td>
                  <td class="print-hide"><span class="date-badge"><?php echo date('M d, Y', strtotime($r['created_at'])); ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr class="summary-row">
                <td colspan="2"><strong>Summary</strong></td>
                <td colspan="2"><strong>Average: <?php echo number_format($average, 2); ?>%</strong></td>
                <td colspan="3" class="print-hide"><strong>Total Subjects: <?php echo count($results); ?></strong></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Visual Performance Chart -->
      <div class="visual-chart-section print-hide">
        <div class="section-header-inline">
          <h3><i class="fas fa-chart-bar"></i> Performance Visualization</h3>
          <select id="chartType" class="chart-selector">
            <option value="bar">Bar Chart</option>
            <option value="horizontal">Horizontal Bars</option>
          </select>
        </div>

        <div class="chart-container" id="chartContainer">
          <?php foreach ($results as $r): ?>
            <div class="chart-bar-item">
              <div class="chart-subject"><?php echo htmlspecialchars(substr($r['subject'], 0, 25)); ?></div>
              <div class="chart-bar-bg">
                <div class="chart-bar-fill" style="width: <?php echo $r['marks']; ?>%; background: <?php 
                  $m = $r['marks'];
                  if ($m >= 90) echo 'linear-gradient(135deg, #10b981, #059669)';
                  elseif ($m >= 70) echo 'linear-gradient(135deg, #3b82f6, #2563eb)';
                  elseif ($m >= 50) echo 'linear-gradient(135deg, #f59e0b, #d97706)';
                  else echo 'linear-gradient(135deg, #ef4444, #dc2626)';
                ?>">
                  <span class="chart-bar-label"><?php echo $r['marks']; ?>%</span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Grade Distribution -->
        <div class="grade-distribution">
          <h4><i class="fas fa-pie-chart"></i> Grade Distribution</h4>
          <div class="distribution-grid">
            <?php
            $gradeCount = ['A+' => 0, 'A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0];
            foreach ($results as $r) {
              $m = $r['marks'];
              if ($m >= 90) $gradeCount['A+']++;
              elseif ($m >= 80) $gradeCount['A']++;
              elseif ($m >= 70) $gradeCount['B']++;
              elseif ($m >= 60) $gradeCount['C']++;
              elseif ($m >= 50) $gradeCount['D']++;
              else $gradeCount['F']++;
            }
            foreach ($gradeCount as $g => $count):
              if ($count > 0):
            ?>
              <div class="distribution-item">
                <div class="dist-grade"><?php echo $g; ?></div>
                <div class="dist-count"><?php echo $count; ?></div>
                <div class="dist-bar">
                  <div class="dist-fill" style="width: <?php echo ($count / count($results)) * 100; ?>%"></div>
                </div>
              </div>
            <?php endif; endforeach; ?>
          </div>
        </div>
      </div>

    <?php else: ?>
      <div class="empty-results">
        <div class="empty-icon">
          <i class="fas fa-clipboard-list"></i>
        </div>
        <h3>No Results Available</h3>
        <p>This student hasn't received any grades yet.</p>
        <a href="enter_marks.php" class="button button-primary">
          <i class="fas fa-plus"></i> Enter Marks
        </a>
      </div>
    <?php endif; ?>

  <?php elseif ($student_id): ?>
    <div class="empty-results">
      <div class="empty-icon error">
        <i class="fas fa-exclamation-triangle"></i>
      </div>
      <h3>Student Not Found</h3>
      <p>The selected student does not exist in the system.</p>
      <a href="view_results.php" class="button button-secondary">
        <i class="fas fa-arrow-left"></i> Go Back
      </a>
    </div>
  <?php else: ?>
    <div class="empty-results">
      <div class="empty-icon">
        <i class="fas fa-search"></i>
      </div>
      <h3>Select a Student</h3>
      <p>Choose a student from the dropdown above to view their academic results and performance report.</p>
      <div class="quick-stats">
        <div class="quick-stat-item">
          <i class="fas fa-users"></i>
          <div>
            <strong><?php echo count($students); ?></strong>
            <span>Total Students</span>
          </div>
        </div>
        <div class="quick-stat-item">
          <i class="fas fa-clipboard-check"></i>
          <div>
            <strong><?php echo $pdo->query('SELECT COUNT(*) FROM marks')->fetchColumn(); ?></strong>
            <span>Total Results</span>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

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