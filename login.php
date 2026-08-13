<?php
/* ============================================================
   Student Study Hub — login.php
   Verifies a returning student's username + password against
   the students table (password_verify against the hash saved
   at registration) and starts a PHP session on success.
   ============================================================ */
session_start();
require_once __DIR__ . '/includes/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, firstname, lastname, password_hash FROM students WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
        $stmt->close();

        if ($student && password_verify($password, $student['password_hash'])) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['firstname'] . ' ' . $student['lastname'];
            header('Location: welcome.php');
            exit;
        } else {
            $error = 'Incorrect username or password.';
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log In - Student Study Hub</title>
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
    <p class="eyebrow">Already Registered?</p>
    <h1>Log In</h1>
    <p class="lede">Use the username and password you set up when you registered.</p>
  </div>
</header>

<main id="main">

<?php if ($error): ?>
  <div class="form-alert show error" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form class="register-form" action="login.php" method="post" novalidate>
  <div class="form-section">
    <h2>
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      Your Login Details
    </h2>
    <div class="field-grid">
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
    </div>
    <div class="form-actions">
      <input type="submit" value="Log In">
    </div>
    <p style="margin-top:1rem;">No account yet? <a href="register.html">Register here</a>.</p>
  </div>
</form>

</main>

<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <h3>Student Study Hub</h3>
      <p>Log back in any time to see your account details.</p>
    </div>
    <div>
      <h3>Quick Links</h3>
      <ul class="footer-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="resources.html">Resources</a></li>
        <li><a href="gallery.html">Gallery</a></li>
        <li><a href="register.html">Register</a></li>
        <li><a href="login.php">Log In</a></li>
        <li><a href="students.php">View Registrations</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Student Study Hub | Registration System</div>
</footer>

</body>
</html>
