<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";

$items = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Inquiries</h1>
  <div style="color:#cfd3ff;">Total: <?php echo count($items); ?></div>
</div>

<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>Status</th>
        <th>Date</th>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Phone</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($items as $q): ?>
        <?php $isFinished = (($q['status'] ?? 'New') === 'Finished'); ?>
        <tr>
          <td>
            <?php if($isFinished): ?>
              <span class="badge" style="background:rgba(60,255,170,0.12);border-color:rgba(60,255,170,0.25);color:#bfffe5;">Finished</span>
            <?php else: ?>
              <span class="badge urgent">New</span>
            <?php endif; ?>
          </td>

          <td><?php echo htmlspecialchars(date("Y-m-d H:i", strtotime($q['created_at']))); ?></td>
          <td><?php echo htmlspecialchars($q['name']); ?></td>
          <td><?php echo htmlspecialchars($q['email']); ?></td>
          <td><?php echo htmlspecialchars($q['subject']); ?></td>
          <td><?php echo htmlspecialchars($q['phone'] ?? ''); ?></td>

          <td style="display:flex; gap:8px; flex-wrap:wrap;">
            <a class="btn" href="inquiry-view.php?id=<?php echo (int)$q['id']; ?>">Open</a>

            <?php if(is_manager() && !$isFinished): ?>
              <a class="btn" style="background:#2bd4a6;"
                 href="inquiry-finish.php?id=<?php echo (int)$q['id']; ?>"
                 data-title="Finish Inquiry"
                 data-confirm="Mark this inquiry as Finished?"
              >
                Mark Finished
              </a>
            <?php endif; ?>

            <?php if(is_manager()): ?>
              <a class="btn" style="background:#ff5c7a;"
                 href="inquiry-delete.php?id=<?php echo (int)$q['id']; ?>"
                 data-title="Delete Inquiry"
                 data-confirm="Delete this inquiry permanently? This cannot be undone."
                 data-danger="1"
              >
                Delete
              </a>
            <?php endif; ?>

            <?php if(!is_manager()): ?>
              <span class="badge" style="background:rgba(255,255,255,0.06);border-color:rgba(255,255,255,0.12);color:#cfd3ff;">View Only</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>

      <?php if(empty($items)): ?>
        <tr><td colspan="7" style="color:#cfd3ff;">No inquiries yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>