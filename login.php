<?php
require_once 'config.php';
$msg = isset($_GET['registered']) ? "<div class='success'>Registered! Please log in.</div>" : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $conn->prepare("SELECT id,name,password,role FROM users WHERE email=?");
    $st->bind_param("s", $_POST['email']); $st->execute();
    $u = $st->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['name'] = $u['name'];
        $_SESSION['role'] = $u['role'];
        header("Location: dashboard.php"); exit;
    }
    $msg = "<div class='error'>Invalid email or password.</div>";
}
include 'header.php';
?>
<div class="card">
<h2>Login</h2>
<?= $msg ?>
<form method="post">
  <label>Email</label><input type="email" name="email" required>
  <label>Password</label><input type="password" name="password" required>
  <button type="submit">Login</button>
</form>
</div>
<?php include 'footer.php'; ?>