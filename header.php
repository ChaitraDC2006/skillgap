<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Skill Gap Analysis System</title>
<link rel="stylesheet" href="/skillgap/style.css">
</head>
<body>
<nav>
  <a class="brand" href="/skillgap/index.php">SkillGap</a>
  <div>
  <?php if (isset($_SESSION['user_id'])): ?>
    <a href="/skillgap/dashboard.php">Dashboard</a>
    <a href="/skillgap/profile.php">Profile</a>
    <a href="/skillgap/assessment.php">Assessment</a>
    <a href="/skillgap/analysis.php">Skill Gap</a>
    <a href="/skillgap/careers.php">Careers</a>
    <a href="/skillgap/resources.php">Resources</a>
    <?php if ($_SESSION['role']==='admin'): ?><a href="/skillgap/admin/index.php">Admin</a><?php endif; ?>
    <a href="/skillgap/logout.php">Logout</a>
  <?php else: ?>
    <a href="/skillgap/login.php">Login</a>
    <a href="/skillgap/register.php">Register</a>
  <?php endif; ?>
  </div>
</nav>
<div class="container">