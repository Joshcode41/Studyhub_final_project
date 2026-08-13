<?php
/* ============================================================
   Student Study Hub — register.php
   Receives the POST from register.html, re-validates on the
   server, inserts the record with a prepared statement, then
   retrieves and displays all registered students so insertion
   and retrieval can both be demonstrated from one page.
   ============================================================ */

require_once __DIR__ . '/includes/db_connect.php';

$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

// ---- 1. Collect + sanitize -----------------------------------
$fields = ['firstname','lastname','dob','gender','email','phone','address',
           'studentid','level','username','password','reason'];

foreach ($fields as $f) {
    $data[$f] = isset($_POST[$f]) ? trim($_POST[$f]) : '';
}

$subjectKeys = ['math' => 'Mathematics', 'science' => 'Science',
                'english' => 'English', 'cs' => 'Computer Studies'];
$subjects = [];
foreach ($subjectKeys as $key => $label) {
    if (!empty($_POST[$key])) $subjects[] = $label;
}
$data['subjects'] = implode(', ', $subjects);

// ---- 2. Server-side validation (mirrors script.js) -----------
$required = [
    'firstname' => 'First name', 'lastname' => 'Last name', 'dob' => 'Date of birth',
    'email' => 'Email address', 'phone' => 'Phone number', 'address' => 'Home address',
    'studentid' => 'Student ID', 'username' => 'Username', 'password' => 'Password'
];
foreach ($required as $key => $label) {
    if ($data[$key] === '') $errors[] = "$label is required.";
}
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if ($data['gender'] === '') $errors[] = "Please select a gender.";

$insertedId = null;

// ---- 3. Uniqueness check (username / email not already taken) --
if (empty($errors)) {
    $stmt = $conn->prepare("SELECT id FROM students WHERE username = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $data['username'], $data['email']);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($existing) {
        // Work out which field(s) actually clashed for a clear message.
        $dupStmt = $conn->prepare("SELECT username, email FROM students WHERE id = ?");
        $dupStmt->bind_param("i", $existing['id']);
        $dupStmt->execute();
        $dup = $dupStmt->get_result()->fetch_assoc();
        $dupStmt->close();

        if ($dup['username'] === $data['username']) {
            $errors[] = "That username is already taken. Please choose another.";
        }
        if ($dup['email'] === $data['email']) {
            $errors[] = "An account already exists with that email address.";
        }
    }
}

// ---- 4. Insert with a prepared statement ----------------------
if (empty($errors)) {
    $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO students
         (firstname,lastname,dob,gender,email,phone,address,studentid,level,subjects,username,password_hash,reason)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)"
    );
    $stmt->bind_param(
        "sssssssssssss",
        $data['firstname'], $data['lastname'], $data['dob'], $data['gender'],
        $data['email'], $data['phone'], $data['address'], $data['studentid'],
        $data['level'], $data['subjects'], $data['username'], $passwordHash, $data['reason']
    );

    if ($stmt->execute()) {
        $insertedId = $stmt->insert_id;
    } else {
        $errors[] = "Could not save your registration: " . $stmt->error;
    }
    $stmt->close();
}

// ---- 5. Retrieve all students for display ----------------------
$students = [];
$result = $conn->query("SELECT id, firstname, lastname, email, studentid, level, subjects, created_at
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
<title>Registration Result - Student Study Hub</title>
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
      <li><a href="register.html" class="active">Register</a></li>
    </ul>
  </div>
</nav>

<header class="page-hero">
  <div class="wrap">
    <p class="eyebrow">PHP + MySQLi</p>
    <h1><?php echo empty($errors) ? 'Registration Received' : 'Registration Could Not Be Saved'; ?></h1>
    <p class="lede">This page is generated by <code>register.php</code>: it received your form over POST, validated it on the server, and talked to the MySQL database.</p>
  </div>
</header>

<main id="main">

<?php if (!empty($errors)): ?>
  <section class="card">
    <span class="tab">Error</span>
    <h2>We found some problems</h2>
    <ul class="tip-list">
      <?php foreach ($errors as $e): ?>
        <li><?php echo htmlspecialchars($e); ?></li>
      <?php endforeach; ?>
    </ul>
    <p><a class="btn btn-outline-ink" href="register.html">&larr; Back to the form</a></p>
  </section>
<?php else: ?>
  <section class="card">
    <span class="tab green">Success</span>
    <h2>Thanks, <?php echo htmlspecialchars($data['firstname']); ?>! Your account was created.</h2>
    <p>Record <strong>#<?php echo (int)$insertedId; ?></strong> was inserted into the <code>students</code> table in <code>studyhub_db</code>. Here is exactly what the server received via <code>$_POST</code>:</p>

    <div class="table-container">
      <table>
        <tr><th>Field</th><th>Value received</th></tr>
        <tr><td>Name</td><td><?php echo htmlspecialchars($data['firstname'] . ' ' . $data['lastname']); ?></td></tr>
        <tr><td>Date of birth</td><td><?php echo htmlspecialchars($data['dob']); ?></td></tr>
        <tr><td>Gender</td><td><?php echo htmlspecialchars($data['gender']); ?></td></tr>
        <tr><td>Email</td><td><?php echo htmlspecialchars($data['email']); ?></td></tr>
        <tr><td>Phone</td><td><?php echo htmlspecialchars($data['phone']); ?></td></tr>
        <tr><td>Address</td><td><?php echo htmlspecialchars($data['address']); ?></td></tr>
        <tr><td>Student ID</td><td><?php echo htmlspecialchars($data['studentid']); ?></td></tr>
        <tr><td>Level of study</td><td><?php echo htmlspecialchars($data['level']); ?></td></tr>
        <tr><td>Subjects of interest</td><td><?php echo htmlspecialchars($data['subjects'] ?: 'None selected'); ?></td></tr>
        <tr><td>Username</td><td><?php echo htmlspecialchars($data['username']); ?></td></tr>
        <tr><td>Password</td><td>••••••••  <em>(stored as a hash, never in plain text)</em></td></tr>
      </table>
    </div>

    <p style="margin-top:1rem;">
      <a class="btn btn-primary" href="register.html">Register another student</a>
      <a class="btn btn-outline-ink" href="login.php">Log in to your new account</a>
    </p>
  </section>
<?php endif; ?>

<section class="card">
  <span class="tab">Retrieved from MySQL</span>
  <h2>All Registered Students (<?php echo count($students); ?>)</h2>
  <p>This table is produced by a fresh <code>SELECT</code> query against the database every time this page loads — proof that data is both being inserted and read back.</p>
  <div class="table-container">
    <table>
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Student ID</th><th>Level</th><th>Subjects</th><th>Registered</th>
      </tr>
      <?php if (empty($students)): ?>
        <tr><td colspan="7">No students registered yet.</td></tr>
      <?php else: foreach ($students as $s): ?>
        <tr>
          <td><?php echo (int)$s['id']; ?></td>
          <td><?php echo htmlspecialchars($s['firstname'] . ' ' . $s['lastname']); ?></td>
          <td><?php echo htmlspecialchars($s['email']); ?></td>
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
      <p>Registration is now backed by PHP and MySQLi.</p>
    </div>
    <div>
      <h3>Quick Links</h3>
      <ul class="footer-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="resources.html">Resources</a></li>
        <li><a href="gallery.html">Gallery</a></li>
        <li><a href="register.html">Register</a></li>
        <li><a href="students.php">View All Registrations</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Student Study Hub | Registration System</div>
</footer>

</body>
</html>
