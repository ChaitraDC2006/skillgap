<?php include 'header.php'; ?>
<div class="card" style="text-align:center">
  <h1>Student Skill Gap Analysis &amp; Career Recommendation</h1>
  <p>Assess your skills, find your gaps, and get career guidance.</p>
  <?php if(!isset($_SESSION['user_id'])): ?>
    <a class="btn" href="register.php">Get Started</a> <a class="btn" href="login.php">Login</a>
  <?php else: ?>
    <a class="btn" href="dashboard.php">Go to Dashboard</a>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>