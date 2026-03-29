<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";

$jobs = $conn->query("
  SELECT j.*, c.name AS category_name
  FROM jobs j
  JOIN categories c ON c.id = j.category_id
  ORDER BY j.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Jobs</h1>

  <?php if(is_manager()): ?>
    <a class="btn" href="job-add.php" style="background:#2bd4a6;">+ Add Job</a>
  <?php else: ?>
    <div class="notice" style="max-width:420px;">
      <div class="icon">👀</div>
      <div>
        <div class="title">View-Only Mode</div>
        <div class="text">Only CEO / Managers can add, edit, or delete jobs.</div>
      </div>
    </div>
  <?php endif; ?>
</div>

<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Country</th>
        <th>Status</th>
        <th>Urgent</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($jobs as $job): ?>
        <tr>
          <td><?php echo htmlspecialchars($job['title']); ?></td>
          <td><?php echo htmlspecialchars($job['category_name']); ?></td>
          <td><?php echo htmlspecialchars($job['country']); ?></td>
          <td><?php echo htmlspecialchars($job['status']); ?></td>
          <td><?php echo ((int)$job['urgent'] === 1) ? 'Yes' : 'No'; ?></td>

          <td style="display:flex; gap:8px; flex-wrap:wrap;">
            <a class="btn" href="../job-details.php?id=<?php echo (int)$job['id']; ?>" target="_blank">View</a>

            <?php if(is_manager()): ?>
              <a class="btn" href="job-edit.php?id=<?php echo (int)$job['id']; ?>">Edit</a>

              <a class="btn" style="background:#ff5c7a;"
                 href="job-delete.php?id=<?php echo (int)$job['id']; ?>"
                 data-title="Delete Job"
                 data-confirm="Delete this job permanently? This cannot be undone."
                 data-danger="1">
                Delete
              </a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>

      <?php if(empty($jobs)): ?>
        <tr><td colspan="6" style="color:#cfd3ff;">No jobs found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>