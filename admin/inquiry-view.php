<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: inquiries.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM inquiries WHERE id=:id LIMIT 1");
$stmt->execute([':id' => $id]);
$q = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$q) { header("Location: inquiries.php"); exit; }

$status = $q['status'] ?? 'New';
$isFinished = ($status === 'Finished');

$companyEmail = "atheekenterprisescmb@gmail.com"; // company mail
$replySubject = "Re: " . ($q['subject'] ?? 'Inquiry');

// Pre-filled reply body (URL encoded line breaks)
$replyBody = "Hello " . ($q['name'] ?? '') . ",%0D%0A%0D%0A"
  . "Thank you for contacting Atheek Enterprises. We received your inquiry about: " . ($q['subject'] ?? '') . ".%0D%0A%0D%0A"
  . "Our reply:%0D%0A"
  . "[Type your message here]%0D%0A%0D%0A"
  . "Regards,%0D%0A"
  . "Atheek Enterprises%0D%0A"
  . "Hotline: 011 266 4979%0D%0A"
  . "Mobile: +94 72 410 1005 / +94 72 155 0555%0D%0A"
  . "Email: " . $companyEmail;

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Inquiry Details</h1>
  <a class="btn" href="inquiries.php" style="background:#2b335c;">← Back</a>
</div>

<div class="card" style="margin-bottom:14px;">
  <p style="color:#cfd3ff; line-height:1.8; margin:0;">
    <b>Status:</b>
    <?php if($isFinished): ?>
      <span class="badge" style="background:rgba(60,255,170,0.12);border-color:rgba(60,255,170,0.25);color:#bfffe5;">Finished</span>
      <?php if(!empty($q['replied_at'])): ?>
        <span style="margin-left:10px; color:#cfd3ff;">
          <b>Replied At:</b> <?php echo htmlspecialchars($q['replied_at']); ?>
        </span>
      <?php endif; ?>
    <?php else: ?>
      <span class="badge urgent">New</span>
    <?php endif; ?>
  </p>
</div>

<div class="grid" style="grid-template-columns:1fr 1fr;">
  <div class="card">
    <h3>Customer</h3>
    <p style="color:#cfd3ff; margin-top:8px;"><b>Name:</b> <?php echo htmlspecialchars($q['name']); ?></p>
    <p style="color:#cfd3ff; margin-top:8px;"><b>Email:</b> <?php echo htmlspecialchars($q['email']); ?></p>
    <p style="color:#cfd3ff; margin-top:8px;"><b>Phone:</b> <?php echo htmlspecialchars($q['phone'] ?? ''); ?></p>
    <p style="color:#cfd3ff; margin-top:8px;"><b>Date:</b> <?php echo htmlspecialchars($q['created_at']); ?></p>
  </div>

  <div class="card">
    <h3>Subject</h3>
    <p style="color:#cfd3ff; margin-top:8px;"><?php echo htmlspecialchars($q['subject']); ?></p>

    <h3 style="margin-top:14px;">Message</h3>
    <p style="color:#cfd3ff; margin-top:8px; line-height:1.6;">
      <?php echo nl2br(htmlspecialchars($q['comment'])); ?>
    </p>
  </div>
</div>

<div class="card" style="margin-top:14px;">
  <h3>Actions</h3>
  <p style="color:#cfd3ff; margin-top:8px;">
    Reply to the customer, then mark the inquiry as finished (or delete if needed).
  </p>

  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
    <a class="btn"
       href="mailto:<?php echo htmlspecialchars($q['email']); ?>?subject=<?php echo urlencode($replySubject); ?>&body=<?php echo $replyBody; ?>">
      Reply via Email
    </a>

    <?php if(!$isFinished): ?>
      <a class="btn" style="background:#2bd4a6;"
         href="inquiry-finish.php?id=<?php echo (int)$q['id']; ?>"
         data-title="Finish Inquiry"
         data-confirm="Mark this inquiry as Finished?"
      >
        Mark Finished
      </a>
    <?php endif; ?>

    <a class="btn" style="background:#ff5c7a;"
       href="inquiry-delete.php?id=<?php echo (int)$q['id']; ?>"
       data-title="Delete Inquiry"
       data-confirm="Delete this inquiry permanently? This cannot be undone."
       data-danger="1"
    >
      Delete
    </a>

    <a class="btn" href="inquiries.php" style="background:#2b335c;">Back</a>
  </div>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>