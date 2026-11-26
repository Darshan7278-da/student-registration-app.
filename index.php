<?php
$submitted = false;
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;

    foreach (['full_name', 'email', 'phone', 'dob', 'gender', 'course', 'address'] as $field) {
        $data[$field] = trim($_POST[$field] ?? '');
    }
}

function h($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <main class="page-wrap">
    <section class="card">
      <div class="header">
        <div class="logo">SR</div>
        <p class="eyebrow">ONLINE APPLICATION</p>
        <h1>Student Registration</h1>
        <p class="subtext">Fill in your details to register for a course.</p>
      </div>

      <?php if ($submitted): ?>
        <div class="success-banner">✓ Registration submitted successfully!</div>
        <h2 class="details-title">Submitted Details</h2>
        <div class="details-grid">
          <div class="detail"><span>Full Name</span><strong><?= h($data['full_name']) ?></strong></div>
          <div class="detail"><span>Email Address</span><strong><?= h($data['email']) ?></strong></div>
          <div class="detail"><span>Phone Number</span><strong><?= h($data['phone']) ?></strong></div>
          <div class="detail"><span>Date of Birth</span><strong><?= h($data['dob']) ?></strong></div>
          <div class="detail"><span>Gender</span><strong><?= h($data['gender']) ?></strong></div>
          <div class="detail"><span>Selected Course</span><strong><?= h($data['course']) ?></strong></div>
          <div class="detail full"><span>Address</span><strong><?= nl2br(h($data['address'])) ?></strong></div>
        </div>
        <button class="button" onclick="window.print()">Print Registration</button>
        <a class="secondary-button" href="index.php">Register Another Student</a>
      <?php else: ?>
        <form id="registrationForm" method="POST" action="index.php">
          <div class="form-grid">
            <div class="field full">
              <label for="full_name">Full Name</label>
              <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
            </div>
            <div class="field">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="field">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" pattern="[0-9]{10}" title="Enter a 10-digit phone number" required>
            </div>
            <div class="field">
              <label for="dob">Date of Birth</label>
              <input type="date" id="dob" name="dob" required>
            </div>
            <div class="field">
              <label for="gender">Gender</label>
              <select id="gender" name="gender" required>
                <option value="">Select gender</option>
                <option>Female</option>
                <option>Male</option>
                <option>Other</option>
                <option>Prefer not to say</option>
              </select>
            </div>
            <div class="field full">
              <label for="course">Course Applying For</label>
              <select id="course" name="course" required>
                <option value="">Choose a course</option>
                <option>Computer Science</option>
                <option>Information Science</option>
                <option>Artificial Intelligence &amp; Machine Learning</option>
                <option>Electronics &amp; Communication</option>
                <option>Mechanical Engineering</option>
                <option>Business Administration</option>
              </select>
            </div>
            <div class="field full">
              <label for="address">Address</label>
              <textarea id="address" name="address" rows="3" placeholder="Enter your address" required></textarea>
            </div>
          </div>
          <button class="button" type="submit">Submit Registration</button>
          <p class="form-note">Please check your information before submitting.</p>
        </form>
      <?php endif; ?>
    </section>
    <footer>Student Registration Form · HTML · CSS · JavaScript · jQuery · PHP</footer>
  </main>
  <script src="script.js"></script>
</body>
</html>
