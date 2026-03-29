<?php
// includes/admin-header.php

// Detect your project folder dynamically (works even if you rename agency folder)
$project = trim(dirname($_SERVER['SCRIPT_NAME']), '/');   // e.g. "agency/admin"
$project = explode('/', $project)[0] ?? 'agency';         // e.g. "agency"
$BASE_URL = "/" . $project;                               // e.g. "/agency"

// Permissions helper (for role-based menus)
require_once __DIR__ . "/permissions.php";

// Logged employee info (optional: used for badge)
$role = $_SESSION['user']['role'] ?? '';
$name = $_SESSION['user']['name'] ?? 'Employee';
$empId = $_SESSION['user']['employee_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Atheek Enterprises - Admin</title>

  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css?v=13">
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/admin.css?v=13">
</head>
<body>

<header class="topbar admin-topbar">
  <div class="container topbar-inner">
    <a class="brand" href="<?php echo $BASE_URL; ?>/admin/dashboard.php">
      <img class="brand-logo"
           src="<?php echo $BASE_URL; ?>/assets/img/atheek-logo.png?v=13"
           alt="Atheek Enterprises Logo"
           onerror="this.onerror=null; this.src='<?php echo $BASE_URL; ?>/assets/img/atheek-logo.png?cachebust='+Date.now();">
      <div class="brand-text">
        <div class="brand-name">
          Atheek Enterprises <span class="license-badge">L.L. NO. 1931</span>
        </div>

        <div class="brand-tag">
          Admin Panel
          <?php if($role): ?>
            <span class="badge" style="margin-left:10px;">
              <?php echo htmlspecialchars(strtoupper(str_replace('_',' ', $role))); ?>
              <?php if($empId): ?> • <?php echo htmlspecialchars($empId); ?><?php endif; ?>
            </span>
          <?php endif; ?>
        </div>
      </div>
    </a>

    <nav class="nav">
      <a href="<?php echo $BASE_URL; ?>/admin/dashboard.php">Dashboard</a>
      <a href="<?php echo $BASE_URL; ?>/admin/inquiries.php">Inquiries</a>
      <a href="<?php echo $BASE_URL; ?>/admin/jobs.php">Jobs</a>

      <?php if (is_manager()): ?>
        <a href="<?php echo $BASE_URL; ?>/admin/employees.php">Employees</a>
        <a href="<?php echo $BASE_URL; ?>/admin/candidates.php">Candidates</a>
      <?php endif; ?>

      <a href="<?php echo $BASE_URL; ?>/index.php" target="_blank">View Site</a>
      <a class="nav-pill danger" href="<?php echo $BASE_URL; ?>/admin/logout.php">Logout</a>
    </nav>
  </div>
</header>

<main class="container admin-wrap">