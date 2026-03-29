<?php
// includes/header.php
$BASE_URL = "/" . trim(explode('/', trim($_SERVER['SCRIPT_NAME'], '/'))[0] ?? 'agency');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Atheek Enterprises - Recruitment Agency</title>

  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css?v=14">
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/light.css?v=14">
</head>
<body>

<header class="topbar">
  <div class="container topbar-inner">
    <a class="brand" href="<?php echo $BASE_URL; ?>/index.php">
      <img class="brand-logo"
           src="<?php echo $BASE_URL; ?>/assets/img/atheek-logo.png?v=14"
           alt="Atheek Enterprises Logo"
           onerror="this.onerror=null; this.src='<?php echo $BASE_URL; ?>/assets/img/atheek-logo.png?cachebust='+Date.now();">
      <div class="brand-text">
        <div class="brand-name">
          Atheek Enterprises <span class="license-badge">L.L. NO. 1931</span>
        </div>
        <div class="brand-tag">Recruitment & Manpower Solutions</div>
      </div>
    </a>

    <nav class="nav">
      <a href="<?php echo $BASE_URL; ?>/index.php">Home</a>
      <a href="<?php echo $BASE_URL; ?>/jobs.php">Find Jobs</a>
      <a href="<?php echo $BASE_URL; ?>/contact.php">Contact</a>
      <a class="nav-pill" href="<?php echo $BASE_URL; ?>/candidate/register.php">Candidate Register</a>
      <a href="<?php echo $BASE_URL; ?>/candidate/login.php">Login</a>
    </nav>
  </div>
</header>

<main class="container">