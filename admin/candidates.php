<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$q = trim($_GET['q'] ?? '');

if ($q !== '') {
  $stmt = $conn->prepare("
    SELECT c.*,
      (SELECT COUNT(*) FROM candidate_documents d WHERE d.candidate_id = c.id) AS doc_count
    FROM candidates c
    WHERE c.full_name LIKE :q OR c.nic LIKE :q OR c.email LIKE :q
    ORDER BY c.created_at DESC
  ");
  $stmt->execute([':q' => "%$q%"]);
  $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  $items = $conn->query("
    SELECT c.*,
      (SELECT COUNT(*) FROM candidate_documents d WHERE d.candidate_id = c.id) AS doc_count
    FROM candidates c
    ORDER BY c.created_at DESC
  ")->fetchAll(PDO::FETCH_ASSOC);
}

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Candidates</h1>
  <div style="color:#cfd3ff;">Total: <?php echo count($items); ?></div>
</div>

<div class="card" style="margin-bottom:14px;">
  <form class="form" method="GET" style="max-width:720px;">
    <input name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search by Name / NIC / Email">
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <button class="btn" type="submit">Search</button>
      <a class="btn" href="candidates.php" style="background:#2b335c;">Clear</a>
    </div>
  </form>
</div>

<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>Date</th>
        <th>Name</th>
        <th>NIC</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Docs</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($items as $c): ?>
        <tr>
          <td><?php echo htmlspecialchars(date("Y-m-d H:i", strtotime($c['created_at']))); ?></td>
          <td><?php echo htmlspecialchars($c['full_name']); ?></td>
          <td><?php echo htmlspecialchars($c['nic']); ?></td>
          <td><?php echo htmlspecialchars($c['email']); ?></td>
          <td><?php echo htmlspecialchars($c['phone']); ?></td>
          <td><?php echo (int)$c['doc_count']; ?></td>
          <td>
            <a class="btn" href="candidate-view.php?id=<?php echo (int)$c['id']; ?>">Open</a>
          </td>
        </tr>
      <?php endforeach; ?>

      <?php if(empty($items)): ?>
        <tr><td colspan="7" style="color:#cfd3ff;">No candidates found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>