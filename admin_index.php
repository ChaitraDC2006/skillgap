<?php
require_once '../config.php'; require_admin();
$stats = [
 'Students' => $conn->query("SELECT COUNT(*) c FROM users WHERE role='student'")->fetch_assoc()['c'],
 'Skills'   => $conn->query("SELECT COUNT(*) c FROM skills")->fetch_assoc()['c'],
 'Careers'  => $conn->query("SELECT COUNT(*) c FROM careers")->fetch_assoc()['c'],
 'Resources'=> $conn->query("SELECT COUNT(*) c FROM resources")->fetch_assoc()['c'],
];
$students = $conn->query("SELECT name,email,department,semester FROM users WHERE role='student'");
include '../header.php';
?>
<h2>Admin Panel</h2>
<div class="grid">
<?php foreach($stats as $k=>$v): ?><div class="card"><h3><?= $k ?></h3><h1><?= $v ?></h1></div><?php endforeach; ?>
</div>
<div class="card">
<a class="btn" href="skills.php">Manage Skills</a>
<a class="btn" href="careers.php">Manage Careers</a>
<a class="btn" href="resources.php">Manage Resources</a></div>
<div class="card"><h3>Students</h3>
<table><tr><th>Name</th><th>Email</th><th>Dept</th><th>Sem</th></tr>
<?php while($s=$students->fetch_assoc()): ?>
<tr><td><?= e($s['name']) ?></td><td><?= e($s['email']) ?></td><td><?= e($s['department']) ?></td><td><?= $s['semester'] ?></td></tr>
<?php endwhile; ?></table></div>
<?php include '../footer.php'; ?>