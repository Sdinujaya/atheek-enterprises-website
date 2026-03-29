<?php
// includes/admin-auth.php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// allowed roles to access admin panel
$allowed = ['ceo','executive_manager','marketing_manager','clerk','admin'];
if (!in_array($_SESSION['user']['role'] ?? '', $allowed, true)) {
  header("Location: login.php");
  exit;
}