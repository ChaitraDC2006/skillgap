<?php
require_once 'config.php'; require_login();
$uid = $_SESSION['user_id'];

$sql = "SELECT c.id,c.title,c.description,
  SUM(LEAST(COALESCE(us.level,0),cs.required_level)) have,
  SUM(cs.required_level) need
  FROM careers c
  JOIN career_skills cs ON cs.career_id=c.id
  LEFT JOIN user_skills us ON us.skill_id=cs.skill_id AND us.user_id=$uid
  GROUP BY c.id";
$list = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
foreach ($list as &$c) { $c['match'] = round($c['have'] / $c['need'] * 100); }
unset($c);
usort($list, fn($a,$b) => $b['match'] <=> $a['match']);

include 'header.php';
?>
<h2>Recommended Careers</h2>
<?php foreach($list as $i=>$c): ?>
<div class="card">
  <h3><?= $i==0 ? '⭐ ' : '' ?><?= e($c['title']) ?> — <?= $c['match'] ?>% match</h3>
  <div class="bar <?= $c['match']<40?'low':($c['match']<70?'mid':'') ?>"><div style="width:<?= $c['match'] ?>%"></div></div>
  <p><?= e($c['description']) ?></p>
  <a class="btn" href="analysis.php?career=<?= $c['id'] ?>">View skill gap</a>
</div>
<?php endforeach; ?>
<?php include 'footer.php'; ?>