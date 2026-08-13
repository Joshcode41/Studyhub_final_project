<?php
/* ============================================================
   Student Study Hub — students.php
   Stand-alone page: connects to MySQL, retrieves every row in
   the students table, and displays it. Useful for demonstrating
   "data retrieval" and "display of retrieved records" on their
   own, without needing to submit the form first.
   ============================================================ */

require_once __DIR__ . '/includes/db_connect.php';

$students = [];
$result = $conn->query("SELECT id, firstname, lastname, email, phone, studentid, level, subjects, created_at
                         FROM students ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) $students[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registered Students - Student Study Hub</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="style.css">
</head>
<body>

<a class="skip-link" href="#main">Skip to content</a>

<nav class="navbar">
  <div class="wrap">
    <a class="brand" href="index.html">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
      <span><span class="brand-amber">Study</span> Hub</span>
    </a>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="resources.html">Resources</a></li>
      <li><a href="gallery.html">Gallery</a></li>
      <li><a href="register.html">Register</a></li>
    </ul>
  </div>
</nav>

<header class="page-hero">
  <div class="wrap">
    <p class="eyebrow">MySQLi</p>
    <h1>Registered Students</h1>
    <p class="lede">Read straight from the <code>studyhub_db.students</code> table via <code>students.php</code> — a live count of every account created through the registration form.</p>
  </div>
</header>

<main id="main">

<section class="card">
  <span class="tab green">Database</span>
  <h2>
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
    All Records (<?php echo count($students); ?>)
  </h2>
  <div class="table-container">
    <table>
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Student ID</th><th>Level</th><th>Subjects</th><th>Registered</th>
      </tr>
      <?php if (empty($students)): ?>
        <tr><td colspan="8">No students registered yet — submit the <a href="register.html">registration form</a> to add one.</td></tr>
      <?php else: foreach ($students as $s): ?>
        <tr>
          <td><?php echo (int)$s['id']; ?></td>
          <td><?php echo htmlspecialchars($s['firstname'] . ' ' . $s['lastname']); ?></td>
          <td><?php echo htmlspecialchars($s['email']); ?></td>
          <td><?php echo htmlspecialchars($s['phone']); ?></td>
          <td><?php echo htmlspecialchars($s['studentid']); ?></td>
          <td><?php echo htmlspecialchars($s['level']); ?></td>
          <td><?php echo htmlspecialchars($s['subjects']); ?></td>
          <td><?php echo htmlspecialchars($s['created_at']); ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </table>
  </div>
</section>

</main>

<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <h3>Student Study Hub</h3>
      <p>Live view of everyone who has registered.</p>
    </div>
    <div>
      <h3>Quick Links</h3>
      <ul class="footer-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="resources.html">Resources</a></li>
        <li><a href="gallery.html">Gallery</a></li>
        <li><a href="register.html">Register</a></li>
        <li><a href="login.php">Log In</a></li>
        <li><a href="students.php">View All Registrations</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Student Study Hub | Registration System</div>
</footer>

</body>
</html>
