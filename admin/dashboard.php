<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";

// Counts
$totalJobs  = (int)$conn->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$activeJobs = (int)$conn->query("SELECT COUNT(*) FROM jobs WHERE status='Active'")->fetchColumn();
$inquiries  = (int)$conn->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();

// Logged employee info
$adminName = $_SESSION['user']['name'] ?? 'Employee';
$empId     = $_SESSION['user']['employee_id'] ?? 'AE-????';

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Admin Dashboard</h1>
  <div style="color:#cfd3ff;">
    Welcome, <?php echo htmlspecialchars($adminName); ?> (<?php echo htmlspecialchars($empId); ?>) 👋
  </div>
</div>

<div class="kpi">
  <div class="card">
    <div class="label">Total Jobs</div>
    <div class="value"><?php echo $totalJobs; ?></div>
  </div>

  <div class="card">
    <div class="label">Active Jobs</div>
    <div class="value"><?php echo $activeJobs; ?></div>
  </div>

  <div class="card">
    <div class="label">Total Inquiries</div>
    <div class="value"><?php echo $inquiries; ?></div>
  </div>
</div>

<div class="card">
  <h3>Quick Actions</h3>
  <p style="color:#cfd3ff; margin-top:8px;">
    Keep your listings fresh — add new jobs, update existing ones, and track inquiries.
  </p>

  <div class="quick-actions">
    <a class="btn" href="jobs.php">Manage Jobs</a>

    <?php if(is_manager()): ?>
      <a class="btn" href="job-add.php" style="background:#2bd4a6;">+ Add New Job</a>
    <?php endif; ?>

    <a class="btn" href="../index.php" target="_blank" style="background:#2b335c;">View Website</a>
    <a class="btn" href="logout.php" style="background:#ff5c7a;">Logout</a>
  </div>

  <?php if(!is_manager()): ?>
    <div class="card" style="margin-top:14px; border-color:rgba(255,122,47,0.25); background:rgba(255,122,47,0.08);">
      <b>Note:</b> You are logged in as <b>Clerk</b> (view-only). Editing actions are restricted to CEO/Managers.
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>