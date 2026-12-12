<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skillgap");
if ($conn->connect_error) { die("DB connection failed: " . $conn->connect_error); }

function require_login() {
    if (!isset($_SESSION['user_id'])) { header("Location: /skillgap/login.php"); exit; }
}
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') { die("Access denied."); }
}
function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }