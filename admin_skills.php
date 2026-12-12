<?php
require_once '../config.php'; require_admin();
if (isset($_POST['add'])) {
  $st = $conn->prepare("INSERT IGNORE INTO skills(name,category) VALUES(?,?)");
  $st->bind_param("ss", $_POST['name'], $_POST['category']); $st->execute();
}
if (isset($_GET['del'])) {
  $st = $conn->prepare("DELETE FROM skills WHERE id=?");
  $st->bind_param("i", $_GET['del']); $st->execute();
  header("Location: skills.php"); exit;
}
$rows = $conn->query("SELECT * FROM skills ORDER BY name");
include '../header.php';
?>
<div class="card"><h2>Manage Skills</h2>
<form method="post">
  <input name="name" placeholder="Skill name" required>
  <select name="category"><option>Technical</option><option>Professional</option></select>
  <button name="add">Add Skill</button>
</form>
<table><tr><th>Name</th><th>Category</th><th></th></tr>
<?php while($r=$rows->fetch_assoc()): ?>
<tr><td><?= e($r['name']) ?></td><td><?= e($r['category']) ?></td>
<td><a class="btn btn-danger" href="?del=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr>
<?php endwhile; ?></table></div>
<?php include '../footer.php'; ?>