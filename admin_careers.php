<?php
require_once '../config.php'; require_admin();
if (isset($_POST['add_career'])) {
  $st = $conn->prepare("INSERT INTO careers(title,description) VALUES(?,?)");
  $st->bind_param("ss", $_POST['title'], $_POST['description']); $st->execute();
}
if (isset($_POST['add_req'])) {
  $st = $conn->prepare("INSERT INTO career_skills VALUES(?,?,?)
     ON DUPLICATE KEY UPDATE required_level=VALUES(required_level)");
  $st->bind_param("iii", $_POST['career_id'], $_POST['skill_id'], $_POST['level']); $st->execute();
}
if (isset($_GET['del'])) {
  $st = $conn->prepare("DELETE FROM careers WHERE id=?");
  $st->bind_param("i", $_GET['del']); $st->execute();
  header("Location: careers.php"); exit;
}
$careers = $conn->query("SELECT * FROM careers")->fetch_all(MYSQLI_ASSOC);
$skills  = $conn->query("SELECT * FROM skills ORDER BY name")->fetch_all(MYSQLI_ASSOC);
include '../header.php';
?>
<div class="card"><h2>Add Career</h2>
<form method="post"><input name="title" placeholder="Title" required>
<textarea name="description" placeholder="Description"></textarea>
<button name="add_career">Add</button></form></div>

<div class="card"><h2>Set Required Skill</h2>
<form method="post">
<select name="career_id"><?php foreach($careers as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?></select>
<select name="skill_id"><?php foreach($skills as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select>
<input type="number" name="level" min="1" max="5" value="3">
<button name="add_req">Save</button></form></div>

<div class="card"><h2>Careers</h2><table>
<?php foreach($careers as $c): ?>
<tr><td><?= e($c['title']) ?></td>
<td><a class="btn btn-danger" href="?del=<?= $c['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr>
<?php endforeach; ?></table></div>
<?php include '../footer.php'; ?>