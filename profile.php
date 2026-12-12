<?php
require_once 'config.php'; require_login();
$uid = $_SESSION['user_id']; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = trim($_POST['qualification']);
    $i = trim($_POST['interests']);
    $c = (int)$_POST['career'] ?: null;
    $st = $conn->prepare("INSERT INTO profiles(user_id,qualification,interests,preferred_career_id)
      VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE qualification=VALUES(qualification),
      interests=VALUES(interests), preferred_career_id=VALUES(preferred_career_id)");
    $st->bind_param("issi", $uid, $q, $i, $c); $st->execute();
    $msg = "<div class='success'>Profile saved.</div>";
}
$p = $conn->query("SELECT * FROM profiles WHERE user_id=$uid")->fetch_assoc() ?: [];
$careers = $conn->query("SELECT * FROM careers");
include 'header.php';
?>
<div class="card"><h2>My Profile</h2><?= $msg ?>
<form method="post">
  <label>Educational Qualification</label>
  <input name="qualification" value="<?= e($p['qualification'] ?? '') ?>" placeholder="e.g. B.E. CSE, 5th sem">
  <label>Interests</label>
  <textarea name="interests" rows="3"><?= e($p['interests'] ?? '') ?></textarea>
  <label>Preferred Career</label>
  <select name="career"><option value="0">-- Select --</option>
  <?php while($c=$careers->fetch_assoc()): ?>
    <option value="<?= $c['id'] ?>" <?= (($p['preferred_career_id'] ?? 0)==$c['id'])?'selected':'' ?>><?= e($c['title']) ?></option>
  <?php endwhile; ?></select>
  <button>Save</button>
</form></div>
<?php include 'footer.php'; ?>