<?php
require_once '../config.php'; require_admin();
if (isset($_POST['add'])) {
  $st = $conn->prepare("INSERT INTO resources(skill_id,title,url,type) VALUES(?,?,?,?)");
  $st->bind_param("isss", $_POST['skill_id'], $_POST['title'], $_POST['url'], $_POST['type']); $st->execute();
}
if (isset($_GET['del'])) {
  $st = $conn->prepare("DELETE FROM resources WHERE id=?");
  $st->bind_param("i", $_GET['del']); $st->execute();
  header("Location: resources.php"); exit;
}
$skills = $conn->query("SELECT * FROM skills ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$rows = $conn->query("SELECT r.*,s.name skill FROM resources r JOIN skills s ON s.id=r.skill_id");
include '../header.php';
?>
<div class="card"><h2>Manage Resources</h2>
<form method="post">
<select name="skill_id"><?php foreach($skills as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select>
<input name="title" placeholder="Title" required>
<input type="url" name="url" placeholder="https://..." required>
<select name="type"><option>Tutorial</option><option>Documentation</option><option>Course</option><option>Practice</option></select>
<button name="add">Add</button></form>
<table><tr><th>Skill</th><th>Title</th><th></th></tr>
<?php while($r=$rows->fetch_assoc()): ?>
<tr><td><?= e($r['skill']) ?></td><td><?= e($r['title']) ?></td>
<td><a class="btn btn-danger" href="?del=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr>
<?php endwhile; ?></table></div>
<?php include '../footer.php'; ?>