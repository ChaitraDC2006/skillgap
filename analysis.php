<?php
require_once 'config.php'; require_login();
$uid = $_SESSION['user_id'];

$p = $conn->query("SELECT preferred_career_id FROM profiles WHERE user_id=$uid")->fetch_assoc();
$cid = (int)($_GET['career'] ?? ($p['preferred_career_id'] ?? 0));
$careers = $conn->query("SELECT id,title FROM careers");

include 'header.php';
?>
<div class="card"><h2>Skill Gap Report</h2>
<form method="get">
  <select name="career" onchange="this.form.submit()">
    <option value="0">-- Select Career --</option>
    <?php while($c=$careers->fetch_assoc()): ?>
      <option value="<?= $c['id'] ?>" <?= $cid==$c['id']?'selected':'' ?>><?= e($c['title']) ?></option>
    <?php endwhile; ?>
  </select>
</form>

<?php if ($cid):
  $st = $conn->prepare("SELECT s.id,s.name,cs.required_level req, COALESCE(us.level,0) cur
    FROM career_skills cs JOIN skills s ON s.id=cs.skill_id
    LEFT JOIN user_skills us ON us.skill_id=s.id AND us.user_id=?
    WHERE cs.career_id=? ORDER BY (cs.required_level-COALESCE(us.level,0)) DESC");
  $st->bind_param("ii", $uid, $cid); $st->execute();
  $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
  $totReq = 0; $totHave = 0;
?>
<table>
<tr><th>Skill</th><th>Current</th><th>Required</th><th>Gap</th><th>Status</th><th>Progress</th></tr>
<?php foreach($rows as $r):
  $gap = max(0, $r['req'] - $r['cur']);
  $totReq += $r['req']; $totHave += min($r['cur'], $r['req']);
  $pct = round(min($r['cur'],$r['req']) / $r['req'] * 100);
  $cls = $pct < 40 ? 'low' : ($pct < 80 ? 'mid' : '');
?>
<tr>
  <td><?= e($r['name']) ?></td><td><?= $r['cur'] ?></td><td><?= $r['req'] ?></td>
  <td><?= $gap ?></td>
  <td><?= $gap==0 ? 'Strong' : 'Needs improvement' ?></td>
  <td style="width:20%"><div class="bar <?= $cls ?>"><div style="width:<?= $pct ?>%"></div></div></td>
</tr>
<?php endforeach;
$overall = $totReq ? round($totHave/$totReq*100) : 0; ?>
</table>
<h3>Overall readiness: <?= $overall ?>%</h3>
<button onclick="window.print()">Print / Save as PDF</button>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>