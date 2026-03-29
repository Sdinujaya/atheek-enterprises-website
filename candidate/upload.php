<?php
require __DIR__ . "/../config/db.php";
session_start();

if (!isset($_SESSION['candidate'])) {
  header("Location: login.php");
  exit;
}

$candidateId = (int)$_SESSION['candidate']['id'];

$success = "";
$error = "";

// Load candidate details
$stmt = $conn->prepare("SELECT * FROM candidates WHERE id=:id LIMIT 1");
$stmt->execute([':id'=>$candidateId]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$c){ die("Candidate not found."); }

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $doc_type = $_POST['doc_type'] ?? 'CV';

  if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
    $error = "Please choose a PDF file.";
  } else {
    $file = $_FILES['pdf'];

    // PDF validation
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
      $error = "Only PDF files are allowed.";
    } else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);
      if ($mime !== 'application/pdf') {
        $error = "Invalid file. Please upload a valid PDF.";
      } else {
        // Size limit (example 10MB)
        if ($file['size'] > 10 * 1024 * 1024) {
          $error = "File too large. Max 10MB.";
        } else {
          $baseDir = __DIR__ . "/../uploads/candidates/" . $candidateId;
          if (!is_dir($baseDir)) mkdir($baseDir, 0777, true);

          // Safe stored name
          $stored = $doc_type . "_" . time() . "_" . bin2hex(random_bytes(4)) . ".pdf";
          $target = $baseDir . "/" . $stored;

          if (move_uploaded_file($file['tmp_name'], $target)) {
            $ins = $conn->prepare("
              INSERT INTO candidate_documents (candidate_id, doc_type, original_name, stored_name, file_size)
              VALUES (:cid,:dt,:on,:sn,:sz)
            ");
            $ins->execute([
              ':cid'=>$candidateId,
              ':dt'=>$doc_type,
              ':on'=>$file['name'],
              ':sn'=>$stored,
              ':sz'=>$file['size']
            ]);
            $success = "Uploaded successfully!";
          } else {
            $error = "Upload failed. Try again.";
          }
        }
      }
    }
  }
}

// List uploaded docs
$docs = $conn->prepare("SELECT * FROM candidate_documents WHERE candidate_id=:id ORDER BY uploaded_at DESC");
$docs->execute([':id'=>$candidateId]);
$docs = $docs->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include __DIR__ . "/../includes/header.php"; ?>

<h1>Upload Documents</h1>
<p style="color:#5A6A92;">
  Welcome, <b><?php echo htmlspecialchars($_SESSION['candidate']['name']); ?></b> — Upload PDF documents only.
</p>

<div class="card" style="margin-top:12px;">
  <h3>Your Details</h3>
  <p style="color:#5A6A92; line-height:1.8; margin-top:10px;">
    <b>Name:</b> <?php echo htmlspecialchars($c['full_name']); ?><br>
    <b>NIC:</b> <?php echo htmlspecialchars($c['nic']); ?><br>
    <b>Email:</b> <?php echo htmlspecialchars($c['email']); ?><br>
    <b>Phone:</b> <?php echo htmlspecialchars($c['phone']); ?>
  </p>
</div>

<?php if($success): ?>
  <div class="card" style="border-color:rgba(60,255,170,0.25); background:rgba(60,255,170,0.08);">
    <?php echo htmlspecialchars($success); ?>
  </div>
<?php endif; ?>

<?php if($error): ?>
  <div class="card" style="border-color:rgba(255,92,122,0.6); background:rgba(255,92,122,0.10);">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<div class="card" style="margin-top:12px;">
  <h3>Upload PDF</h3>
  <form class="form" method="POST" enctype="multipart/form-data">
    <select name="doc_type">
      <option value="CV">CV</option>
      <option value="Passport">Passport</option>
      <option value="NIC">NIC</option>
      <option value="Certificate">Certificate</option>
      <option value="Other">Other</option>
    </select>

    <input type="file" name="pdf" accept="application/pdf" required>
    <button class="btn" type="submit">Upload</button>
    <a class="btn btn-soft" href="logout.php">Logout</a>
  </form>
</div>

<div class="card" style="margin-top:12px;">
  <h3>Your Uploaded Documents</h3>

  <?php if(empty($docs)): ?>
    <p style="color:#5A6A92; margin-top:8px;">No documents uploaded yet.</p>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Type</th>
          <th>File</th>
          <th>Uploaded</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($docs as $d): ?>
          <tr>
            <td><?php echo htmlspecialchars($d['doc_type']); ?></td>
            <td><?php echo htmlspecialchars($d['original_name']); ?></td>
            <td><?php echo htmlspecialchars($d['uploaded_at']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>