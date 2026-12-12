<?php
require_once 'config.php'; require_login();
$uid = $_SESSION['user_id'];
$cnt = $conn->query("SELECT COUNT(*) c FROM user_skills WHERE user_id=$uid")->fetch_assoc()['c'];
include 'header.php';
?>
<div class="card"><h2>Welcome, <?= e($_SESSION['name']) ?></h2>
<p>Skills assessed: <b><?= $cnt ?></b></p></div>
<div class="grid">
  <div class="card"><h3>1. Profile</h3><p>Add qualifications and interests.</p><a class="btn" href="profile.php">Open</a></div>
  <div class="card"><h3>2. Assessment</h3><p>Rate your skills 1–5.</p><a class="btn" href="assessment.php">Start</a></div>
  <div class="card"><h3>3. Skill Gap</h3><p>See your gap report.</p><a class="btn" href="analysis.php">View</a></div>
  <div class="card"><h3>4. Careers</h3><p>Top career matches.</p><a class="btn" href="careers.php">View</a></div>
  <div class="card"><h3>5. Resources</h3><p>Learn what you're missing.</p><a class="btn" href="resources.php">View</a></div>
</div>
<?php include 'footer.php'; ?>