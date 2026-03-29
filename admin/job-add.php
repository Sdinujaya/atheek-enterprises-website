<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$success = "";
$error = "";

// categories
$cats = $conn->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $country = trim($_POST['country'] ?? '');
  $city = trim($_POST['city'] ?? '');
  $job_type = trim($_POST['job_type'] ?? '');
  $currency = trim($_POST['currency'] ?? 'LKR');
  $salary_min = trim($_POST['salary_min'] ?? '');
  $salary_max = trim($_POST['salary_max'] ?? '');
  $urgent = isset($_POST['urgent']) ? 1 : 0;
  $status = trim($_POST['status'] ?? 'Active');
  $description = trim($_POST['description'] ?? '');

  if ($title === '' || $category_id <= 0 || $country === '' || $job_type === '' || $description === '') {
    $error = "Please fill required fields.";
  } else {

    // --- PNG upload (required) ---
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
      $error = "Job image is required (PNG only).";
    } else {
      $file = $_FILES['image'];
      $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

      if ($ext !== 'png') {
        $error = "Only PNG images are allowed.";
      } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if ($mime !== 'image/png') {
          $error = "Invalid image file. Upload a real PNG.";
        } else {

          // ✅ 20MB limit
          if ($file['size'] > 20 * 1024 * 1024) {
            $error = "Image too large. Max 20MB.";
          } else {

            $uploadDir = __DIR__ . "/../uploads/jobs";
            if (!is_dir($uploadDir)) {
              mkdir($uploadDir, 0777, true);
            }

            $stored = "job_" . time() . "_" . bin2hex(random_bytes(4)) . ".png";
            $target = $uploadDir . "/" . $stored;

            if (!move_uploaded_file($file['tmp_name'], $target)) {
              $error = "Image upload failed.";
            } else {

              $stmt = $conn->prepare("
                INSERT INTO jobs
                (title, category_id, country, city, job_type, currency, salary_min, salary_max, urgent, status, description, image, created_at)
                VALUES
                (:t,:cid,:co,:ct,:jt,:cur,:min,:max,:u,:st,:d,:img,NOW())
              ");

              $stmt->execute([
                ':t'   => $title,
                ':cid' => $category_id,
                ':co'  => $country,
                ':ct'  => $city,
                ':jt'  => $job_type,
                ':cur' => $currency,
                ':min' => ($salary_min === '' ? null : $salary_min),
                ':max' => ($salary_max === '' ? null : $salary_max),
                ':u'   => $urgent,
                ':st'  => $status,
                ':d'   => $description,
                ':img' => $stored
              ]);

              $success = "Job post created successfully!";
            }
          }
        }
      }
    }
  }
}

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Add Job Post</h1>
  <a class="btn" href="jobs.php" style="background:#2b335c;">← Back</a>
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

<div class="card">
  <form class="form" method="POST" enctype="multipart/form-data">
    <input name="title" placeholder="Job Title *" required>

    <select name="category_id" required>
      <option value="0">Select Category *</option>
      <?php foreach($cats as $c): ?>
        <option value="<?php echo (int)$c['id']; ?>">
          <?php echo htmlspecialchars($c['name']); ?>
        </option>
      <?php endforeach; ?>
    </select>

    <input name="country" placeholder="Country *" required>
    <input name="city" placeholder="City (optional)">
    <input name="job_type" placeholder="Job Type (Full Time / Part Time) *" required>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <input name="currency" placeholder="Currency (LKR/AED/etc)" value="LKR" style="flex:1;">
      <input name="salary_min" placeholder="Salary Min" style="flex:1;">
      <input name="salary_max" placeholder="Salary Max" style="flex:1;">
    </div>

    <textarea name="description" placeholder="Job Description *" required></textarea>

    <label style="color:#cfd3ff; font-weight:700;">Job Image (PNG only) *</label>
    <input type="file" name="image" accept="image/png" required>
    <small style="display:block; margin-top:6px; color:#b8c3ff;">
      Max file size: 20MB (PNG only)
    </small>

    <label style="display:flex; gap:10px; align-items:center; color:#cfd3ff;">
      <input type="checkbox" name="urgent" style="width:auto;"> Mark as Urgent (Top-up)
    </label>

    <select name="status">
      <option value="Active">Active</option>
      <option value="Inactive">Inactive</option>
    </select>

    <button class="btn" type="submit">Create Job Post</button>
  </form>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>