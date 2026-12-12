<?php
require_once 'config.php'; require_login();
$uid = $_SESSION['user_id'];
$p = $conn->query("SELECT preferred_career_id FROM profiles WHERE user_id=$uid")->fetch_assoc();
$cid = (int)($p['preferred_career_id'] ?? 0);

if ($cid) {
  $sql = "SELECT s.name skill, r.title, r.url, r.type FROM career_skills cs
    JOIN skills s ON s.id=cs.skill_id
    JOIN resources r ON r.skill_id=s.id
    LEFT JOIN user_skills us ON us.skill_id=s.id AND us.user_id=$uid
    WHERE cs.career_id=$cid AND COALESCE(us.level,0) < cs.required_level";
} else {
  $sql = "SELECT s.name skill, r.title, r.url, r.type FROM resources r JOIN skills s ON s.id=r.skill_id";
}
$rows = $conn->query($sql);
include 'header.php';
?>
<div class="card"><h2>Learning Resources</h2>
<?php if(!$cid): ?><p>Select a preferred career in your profile for personalised suggestions.</p><?php endif; ?>
<table><tr><th>Skill</th><th>Resource</th><th>Type</th></tr>
<?php while($r=$rows->fetch_assoc()): ?>
<tr><td><?= e($r['skill']) ?></td>
<td><a href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><?= e($r['title']) ?></a></td>
<td><?= e($r['type']) ?></td></tr>
<?php endwhile; ?></table></div>
<?php include 'footer.php'; ?>