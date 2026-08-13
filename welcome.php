<?php
/* ============================================================
   Student Study Hub — welcome.php
   Session-protected: redirects to login.php if nobody is
   logged in. Retrieves the logged-in student's own row from
   MySQL to display, separate from the public students.php list.
   ============================================================ */
session_start();
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/includes/db_connect.php';

$stmt = $conn->prepare("SELECT firstname, lastname, email, studentid, level, subjects, created_at FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $_SESSION['student_id']);
$stmt->execute();
$me = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account - Student Study Hub</title>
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
      <li><a href="logout.php">Log Out</a></li>
    </ul>
  </div>
</nav>

<header class="page-hero">
  <div class="wrap">
    <p class="eyebrow">My Account</p>
    <h1>Welcome back, <?php echo htmlspecialchars($me['firstname']); ?>!</h1>
    <p class="lede">You're logged in. Head to Resources to keep studying, or check the details below.</p>
  </div>
</header>

<main id="main">

<section class="card">
  <span class="tab green">Your Details</span>
  <h2>Account Overview</h2>
  <div class="table-container">
    <table>
      <tr><th>Field</th><th>Value</th></tr>
      <tr><td>Name</td><td><?php echo htmlspecialchars($me['firstname'] . ' ' . $me['lastname']); ?></td></tr>
      <tr><td>Email</td><td><?php echo htmlspecialchars($me['email']); ?></td></tr>
      <tr><td>Student ID</td><td><?php echo htmlspecialchars($me['studentid']); ?></td></tr>
      <tr><td>Level of study</td><td><?php echo htmlspecialchars($me['level']); ?></td></tr>
      <tr><td>Subjects of interest</td><td><?php echo htmlspecialchars($me['subjects'] ?: 'None selected'); ?></td></tr>
      <tr><td>Registered on</td><td><?php echo htmlspecialchars($me['created_at']); ?></td></tr>
    </table>
  </div>
  <p style="margin-top:1rem;">
    <a class="btn btn-primary" href="resources.html">Go to Resources</a>
    <a class="btn btn-outline-ink" href="gallery.html">Go to Gallery</a>
  </p>
</section>

</main>

<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <h3>Student Study Hub</h3>
      <p>Glad to have you back.</p>
    </div>
    <div>
      <h3>Quick Links</h3>
      <ul class="footer-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="resources.html">Resources</a></li>
        <li><a href="gallery.html">Gallery</a></li>
        <li><a href="logout.php">Log Out</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Student Study Hub | Registration System</div>
</footer>

</body>
</html>
