<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header("Location: jobs.php");
  exit;
}

$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Load job
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
  header("Location: jobs.php");
  exit;
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $country = trim($_POST['country'] ?? '');
  $city = trim($_POST['city'] ?? '');
  $salary_min = trim($_POST['salary_min'] ?? '');
  $salary_max = trim($_POST['salary_max'] ?? '');
  $currency = trim($_POST['currency'] ?? 'LKR');
  $job_type = trim($_POST['job_type'] ?? 'Full Time');
  $urgent = isset($_POST['urgent']) ? 1 : 0;
  $status = trim($_POST['status'] ?? 'Active');
  $description = trim($_POST['description'] ?? '');

  if ($title === '' || $category_id <= 0 || $country === '' || $description === '') {
    $error = "Please fill all required fields (Title, Category, Country, Description).";
  } else {
    $salary_min_val = ($salary_min === '') ? null : (int)$salary_min;
    $salary_max_val = ($salary_max === '') ? null : (int)$salary_max;

    $update = $conn->prepare("
      UPDATE jobs SET
        title=:t,
        category_id=:cid,
        country=:co,
        city=:ci,
        salary_min=:smin,
        salary_max=:smax,
        currency=:cur,
        job_type=:jt,
        urgent=:u,
        description=:d,
        status=:st
      WHERE id=:id
    ");

    $update->execute([
      ':t' => $title,
      ':cid' => $category_id,
      ':co' => $country,
      ':ci' => ($city === '' ? null : $city),
      ':smin' => $salary_min_val,
      ':smax' => $salary_max_val,
      ':cur' => $currency,
      ':jt' => $job_type,
      ':u' => $urgent,
      ':d' => $description,
      ':st' => $status,
      ':id' => $id
    ]);

    // Reload job for showing updated values
    $stmt->execute([':id' => $id]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    $success = "Job updated successfully!";
  }
}

include __DIR__ . "/../includes/admin-header.php";
?>

<h1>Edit Job</h1>

<?php if($success): ?>
  <div class="card" style="border-color:rgba(60,92,255,0.6)"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if($error): ?>
  <div class="card" style="border-color:rgba(255,92,122,0.6)"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form class="form" method="POST">
  <input name="title" placeholder="Job Title *" value="<?php echo htmlspecialchars($job['title']); ?>" required>

  <select name="category_id" required>
    <option value="">Select Category *</option>
    <?php foreach($categories as $cat): ?>
      <option value="<?php echo (int)$cat['id']; ?>"
        <?php if((int)$job['category_id'] === (int)$cat['id']) echo "selected"; ?>>
        <?php echo htmlspecialchars($cat['name']); ?>
      </option>
    <?php endforeach; ?>
  </select>

  <input name="country" placeholder="Country *" value="<?php echo htmlspecialchars($job['country']); ?>" required>
  <input name="city" placeholder="City (optional)" value="<?php echo htmlspecialchars($job['city'] ?? ''); ?>">

  <input name="salary_min" type="number" placeholder="Salary Min (optional)" value="<?php echo htmlspecialchars($job['salary_min'] ?? ''); ?>">
  <input name="salary_max" type="number" placeholder="Salary Max (optional)" value="<?php echo htmlspecialchars($job['salary_max'] ?? ''); ?>">

  <input name="currency" placeholder="Currency" value="<?php echo htmlspecialchars($job['currency'] ?? 'LKR'); ?>">

  <select name="job_type">
    <?php
      $types = ['Full Time','Part Time','Contract'];
      foreach($types as $t):
    ?>
      <option <?php if(($job['job_type'] ?? 'Full Time') === $t) echo "selected"; ?>>
        <?php echo htmlspecialchars($t); ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label style="display:flex; align-items:center; gap:10px;">
    <input type="checkbox" name="urgent" <?php if((int)$job['urgent'] === 1) echo "checked"; ?>>
    Mark as Urgent
  </label>

  <select name="status">
    <option value="Active" <?php if($job['status'] === 'Active') echo "selected"; ?>>Active</option>
    <option value="Inactive" <?php if($job['status'] === 'Inactive') echo "selected"; ?>>Inactive</option>
  </select>

  <textarea name="description" placeholder="Job Description *" required><?php echo htmlspecialchars($job['description']); ?></textarea>

  <button class="btn" type="submit">Update Job</button>
  <a class="btn" href="jobs.php" style="margin-left:10px; background:#2b335c;">Back</a>
</form>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>