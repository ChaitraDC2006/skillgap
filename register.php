<?php
require_once 'config.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); $email = trim($_POST['email']);
    $phone = trim($_POST['phone']); $dept = trim($_POST['department']);
    $sem = (int)$_POST['semester']; $pass = $_POST['password'];

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $msg = "<div class='error'>Enter valid details (password min 6 chars).</div>";
    } else {
        $chk = $conn->prepare("SELECT id FROM users WHERE email=?");
        $chk->bind_param("s", $email); $chk->execute(); $chk->store_result();
        if ($chk->num_rows > 0) {
            $msg = "<div class='error'>Email already registered.</div>";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $st = $conn->prepare("INSERT INTO users(name,email,phone,department,semester,password) VALUES(?,?,?,?,?,?)");
            $st->bind_param("ssssis", $name, $email, $phone, $dept, $sem, $hash);
            if ($st->execute()) { header("Location: login.php?registered=1"); exit; }
            $msg = "<div class='error'>Registration failed.</div>";
        }
    }
}
include 'header.php';
?>
<div class="card">
<h2>Student Registration</h2>
<?= $msg ?>
<form method="post" onsubmit="return validateForm()">
  <label>Name</label><input name="name" required>
  <label>Email</label><input type="email" name="email" required>
  <label>Phone</label><input name="phone" pattern="[0-9]{10}" title="10 digit number">
  <label>Department</label>
  <select name="department">
    <option>CSE</option><option>ISE</option><option>ECE</option><option>AIML</option><option>Other</option>
  </select>
  <label>Semester</label><input type="number" name="semester" min="1" max="8" required>
  <label>Password</label><input type="password" name="password" id="pw" required>
  <button type="submit">Register</button>
</form>
</div>
<script>
function validateForm(){
  if(document.getElementById('pw').value.length < 6){ alert('Password must be at least 6 characters'); return false; }
  return true;
}
</script>
<?php include 'footer.php'; ?>