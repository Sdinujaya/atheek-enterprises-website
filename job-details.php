<?php
require "config/db.php";
include "includes/header.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  echo "<p>Invalid job.</p>";
  include "includes/footer.php";
  exit;
}

$stmt = $conn->prepare("
  SELECT j.*, c.name AS category_name
  FROM jobs j
  JOIN categories c ON c.id = j.category_id
  WHERE j.id = :id
  LIMIT 1
");
$stmt->execute([':id' => $id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
  echo "<p>Job not found.</p>";
  include "includes/footer.php";
  exit;
}
?>

<h1>
  <?php echo htmlspecialchars($job['title']); ?>
  <?php if ((int)$job['urgent'] === 1): ?>
    <span class="badge urgent">Urgent</span>
  <?php endif; ?>
</h1>

<!-- Meta line -->
<p class="job-meta" style="margin:10px 0 18px;">
  <?php echo htmlspecialchars($job['category_name']); ?> •
  <?php echo htmlspecialchars($job['country']); ?>
  <?php if (!empty($job['city'])) echo " • " . htmlspecialchars($job['city']); ?>
  <?php if (!empty($job['job_type'])) echo " • " . htmlspecialchars($job['job_type']); ?>
</p>

<!-- ✅ Job Post Image (FULL IMAGE, NO CROP) -->
<?php if (!empty($job['image'])): ?>
  <div class="card" style="margin: 12px 0 14px; padding:12px; overflow:hidden;">
    <div style="
      width:100%;
      border-radius:18px;
      overflow:hidden;
      border:1px solid rgba(11,23,54,0.10);
      background: rgba(255,255,255,0.75);
      display:flex;
      justify-content:center;
      align-items:center;
    ">
      <img
        src="job-image.php?id=<?php echo (int)$job['id']; ?>"
        alt="Job Post Image"
        style="
          width:100%;
          height:auto;
          max-height:700px;
          object-fit:contain;
          display:block;
        "
      >
    </div>
  </div>
<?php endif; ?>

<div class="card">
  <h3>Salary</h3>
  <p class="job-value" style="margin-top:8px;">
    <?php
      $min = $job['salary_min'];
      $max = $job['salary_max'];
      $cur = $job['currency'];
      if ($min && $max) echo htmlspecialchars("$cur $min - $max");
      else echo "Negotiable";
    ?>
  </p>
</div>

<div class="card" style="margin-top:14px;">
  <h3>Description</h3>
  <p class="job-value" style="margin-top:8px; line-height:1.6;">
    <?php echo nl2br(htmlspecialchars($job['description'])); ?>
  </p>
</div>

<a class="btn" style="margin-top:16px;"
   href="contact.php?subject=<?php echo urlencode('Inquiry about: ' . $job['title']); ?>">
  Inquire About This Job
</a>

<?php include "includes/footer.php"; ?>