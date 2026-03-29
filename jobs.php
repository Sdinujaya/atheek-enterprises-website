<?php
require "config/db.php";
include "includes/header.php";

// categories for dropdown
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// filters
$keyword = trim($_GET['q'] ?? '');
$category_id = (int)($_GET['category_id'] ?? 0);

$sql = "
  SELECT j.*, c.name AS category_name
  FROM jobs j
  JOIN categories c ON c.id = j.category_id
  WHERE j.status='Active'
";
$params = [];

if ($category_id > 0) {
  $sql .= " AND j.category_id = :category_id";
  $params[':category_id'] = $category_id;
}
if ($keyword !== '') {
  $sql .= " AND (j.title LIKE :kw OR j.country LIKE :kw OR j.city LIKE :kw)";
  $params[':kw'] = "%$keyword%";
}

/* ✅ Urgent top-up first, then newest */
$sql .= " ORDER BY j.urgent DESC, j.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Find Jobs</h1>

<!-- Candidate CTA -->
<div class="card" style="margin: 14px 0 16px;">
  <h3 style="margin-bottom:6px;">Ready to Apply? Upload Your Documents</h3>
  <p style="margin-top:6px;">
    Register to upload your <b>CV, Passport, NIC, and Certificates</b> securely (PDF only).
  </p>
  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
    <a class="btn" href="candidate/register.php">Candidate Register</a>
    <a class="btn btn-soft" href="candidate/login.php">Candidate Login</a>
  </div>
</div>

<form class="form" method="GET" action="jobs.php">
  <input type="text" name="q" placeholder="Search by job title / country / city"
         value="<?php echo htmlspecialchars($keyword); ?>">

  <select name="category_id">
    <option value="0">All Categories</option>
    <?php foreach($categories as $cat): ?>
      <option value="<?php echo (int)$cat['id']; ?>"
        <?php if($category_id === (int)$cat['id']) echo "selected"; ?>>
        <?php echo htmlspecialchars($cat['name']); ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button class="btn" type="submit">Search</button>
</form>

<div class="grid">
  <?php foreach($jobs as $job): ?>
    <div class="card">

      <!-- ✅ Job Post Image (FULL IMAGE, NO CROP) -->
      <?php if(!empty($job['image'])): ?>
        <div style="
          border-radius:18px;
          overflow:hidden;
          border:1px solid rgba(11,23,54,0.10);
          background: rgba(255,255,255,0.75);
          display:flex;
          align-items:center;
          justify-content:center;
          padding:10px;
        ">
          <img
            src="job-image.php?id=<?php echo (int)$job['id']; ?>"
            alt="Job Image"
            style="
              width:100%;
              height:auto;
              max-height:260px;
              object-fit:contain;
              display:block;
            ">
        </div>
      <?php endif; ?>

      <h3 style="margin-top:12px; margin-bottom:6px;">
        <?php echo htmlspecialchars($job['title']); ?>
        <?php if((int)$job['urgent'] === 1): ?>
          <span class="badge urgent">Urgent</span>
        <?php endif; ?>
      </h3>

      <p class="job-meta" style="margin-top:6px;">
        <?php echo htmlspecialchars($job['category_name']); ?> •
        <?php echo htmlspecialchars($job['country']); ?>
        <?php if(!empty($job['city'])) echo " • " . htmlspecialchars($job['city']); ?>
      </p>

      <div style="margin-top:12px;">
        <a class="btn" href="job-details.php?id=<?php echo (int)$job['id']; ?>">View Details</a>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if(empty($jobs)): ?>
    <div class="card">
      <h3>No jobs found</h3>
      <p style="margin-top:6px;">Try another keyword or choose a different category.</p>
    </div>
  <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>