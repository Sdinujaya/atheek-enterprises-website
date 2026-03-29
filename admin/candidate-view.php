<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: candidates.php"); exit; }

// candidate
$stmt = $conn->prepare("SELECT * FROM candidates WHERE id=:id LIMIT 1");
$stmt->execute([':id'=>$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$c){ header("Location: candidates.php"); exit; }

// docs
$docStmt = $conn->prepare("SELECT * FROM candidate_documents WHERE candidate_id=:id ORDER BY uploaded_at DESC");
$docStmt->execute([':id'=>$id]);
$docs = $docStmt->fetchAll(PDO::FETCH_ASSOC);

// Age calc from DOB
function calc_age($dob){
  if(!$dob) return '';
  try{
    $d = new DateTime($dob);
    $now = new DateTime();
    return $now->diff($d)->y;
  }catch(Exception $e){ return ''; }
}

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Candidate Details</h1>
  <a class="btn" href="candidates.php" style="background:#2b335c;">← Back</a>
</div>

<div class="grid" style="grid-template-columns:1fr 1fr;">
  <div class="card">
    <h3>Candidate</h3>
    <p style="color:#cfd3ff; line-height:1.8; margin-top:10px;">
      <b>Name:</b> <?php echo htmlspecialchars($c['full_name']); ?><br>
      <b>Address:</b> <?php echo htmlspecialchars($c['address']); ?><br>
      <b>DOB:</b> <?php echo htmlspecialchars($c['dob']); ?>
      <?php if($c['dob']): ?> (Age: <?php echo htmlspecialchars(calc_age($c['dob'])); ?>)<?php endif; ?><br>
      <b>NIC:</b> <?php echo htmlspecialchars($c['nic']); ?><br>
      <b>Email:</b> <?php echo htmlspecialchars($c['email']); ?><br>
      <b>Phone:</b> <?php echo htmlspecialchars($c['phone']); ?><br>
      <b>Registered:</b> <?php echo htmlspecialchars($c['created_at']); ?><br>
    </p>
  </div>

  <div class="card">
    <h3>Privacy</h3>
    <p style="color:#cfd3ff; line-height:1.6; margin-top:10px;">
      Candidate documents are stored securely and cannot be accessed by direct URL.
      Use the buttons below to retrieve files through the admin system.
    </p>

    <div class="notice" style="margin-top:14px;">
      <div class="icon">🔒</div>
      <div>
        <div class="title">Secure Access</div>
        <div class="text">Only CEO / Managers can view, download and delete candidate documents.</div>
      </div>
    </div>
  </div>
</div>

<div class="card" style="margin-top:14px;">
  <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:center;">
    <h3 style="margin:0;">Uploaded Documents</h3>

    <?php if(!empty($docs)): ?>
      <a class="btn" href="candidate-zip.php?candidate_id=<?php echo (int)$c['id']; ?>" style="background:#2bd4a6;">
        ⬇ Download All (ZIP)
      </a>
    <?php endif; ?>
  </div>

  <?php if(empty($docs)): ?>
    <p style="color:#cfd3ff; margin-top:8px;">No documents uploaded yet.</p>
  <?php else: ?>
    <table class="table" style="margin-top:10px;">
      <thead>
        <tr>
          <th>Type</th>
          <th>Original File</th>
          <th>Size</th>
          <th>Uploaded</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($docs as $d): ?>
          <tr>
            <td><?php echo htmlspecialchars($d['doc_type']); ?></td>
            <td><?php echo htmlspecialchars($d['original_name']); ?></td>
            <td><?php echo round(((int)$d['file_size'])/1024, 1); ?> KB</td>
            <td><?php echo htmlspecialchars($d['uploaded_at']); ?></td>
            <td style="display:flex; gap:8px; flex-wrap:wrap;">
              <a class="btn"
                 href="candidate-download.php?doc_id=<?php echo (int)$d['id']; ?>">
                Download
              </a>

              <a class="btn" style="background:#ff5c7a;"
                 href="candidate-doc-delete.php?doc_id=<?php echo (int)$d['id']; ?>&candidate_id=<?php echo (int)$c['id']; ?>"
                 data-title="Delete Document"
                 data-confirm="Delete this document permanently? This cannot be undone."
                 data-danger="1">
                Delete
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>