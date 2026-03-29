<?php
require "config/db.php";
include "includes/header.php";

// categories
$catStmt = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// latest jobs (URGENT FIRST)
$jobStmt = $conn->query("
  SELECT j.*, c.name AS category_name
  FROM jobs j
  JOIN categories c ON c.id = j.category_id
  WHERE j.status='Active'
  ORDER BY j.urgent DESC, j.created_at DESC
  LIMIT 6
");
$jobs = $jobStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero">
  <h1 class="hero-title">YOUR SUCCESS STARTS<br>WITH THE RIGHT HIRE</h1>
  <p>Find foreign job vacancies, apply easily, and connect with trusted recruitment support.</p>

  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;">
    <a class="btn" href="jobs.php">Find Your Job</a>

    <a class="btn btn-soft" href="candidate/register.php">
      Register & Upload Documents
    </a>

    <a class="btn btn-soft" href="candidate/login.php" style="background:rgba(255,255,255,0.65);">
      Candidate Login
    </a>
  </div>
</section>

<h2>Popular Job Categories</h2>
<div class="grid">
  <?php foreach($categories as $cat): ?>
    <div class="card">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
        <div style="
          width:44px;height:44px;border-radius:14px;
          background: linear-gradient(135deg, rgba(47,107,255,0.20), rgba(255,122,47,0.12));
          border:1px solid rgba(11,23,54,0.10);
          display:flex;align-items:center;justify-content:center;
          font-weight:900;">
          AE
        </div>
        <div>
          <h3 style="margin:0;"><?php echo htmlspecialchars($cat['name']); ?></h3>
          <p style="margin-top:4px;">Explore verified opportunities in this category.</p>
        </div>
      </div>
      <a class="btn" href="jobs.php?category_id=<?php echo (int)$cat['id']; ?>">View Jobs</a>
    </div>
  <?php endforeach; ?>
</div>

<h2>Latest Jobs</h2>
<table class="table">
  <thead>
    <tr>
      <th>Job</th>
      <th>Category</th>
      <th>Country</th>
      <th>Salary</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
  <?php foreach($jobs as $job): ?>
    <tr>
      <td>
        <?php echo htmlspecialchars($job['title']); ?>
        <?php if((int)$job['urgent'] === 1): ?>
          <span class="badge urgent">Urgent</span>
        <?php endif; ?>
      </td>
      <td><?php echo htmlspecialchars($job['category_name']); ?></td>
      <td><?php echo htmlspecialchars($job['country']); ?></td>
      <td>
        <?php
          $min = $job['salary_min'];
          $max = $job['salary_max'];
          $cur = $job['currency'];

          if($min && $max) echo htmlspecialchars("$cur $min - $max");
          else echo "Negotiable";
        ?>
      </td>
      <td>
        <a class="btn" href="job-details.php?id=<?php echo (int)$job['id']; ?>">View</a>
      </td>
    </tr>
  <?php endforeach; ?>

  <?php if(empty($jobs)): ?>
    <tr><td colspan="5" style="color:#5A6A92;">No active jobs found.</td></tr>
  <?php endif; ?>
  </tbody>
</table>

<?php include "includes/footer.php"; ?>