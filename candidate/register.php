<?php
require __DIR__ . "/../config/db.php";
session_start();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $full_name = trim($_POST['full_name'] ?? '');
  $address   = trim($_POST['address'] ?? '');
  $dob       = trim($_POST['dob'] ?? '');
  $nic       = trim($_POST['nic'] ?? '');
  $email     = trim($_POST['email'] ?? '');
  $phone     = trim($_POST['phone'] ?? '');
  $password  = $_POST['password'] ?? '';
  $agree     = isset($_POST['agree']);

  if ($full_name==='' || $address==='' || $dob==='' || $nic==='' || $email==='' || $phone==='' || $password==='') {
    $error = "Please fill all fields.";
  } elseif (!$agree) {
    $error = "You must accept the privacy agreement.";
  } else {
    // Check duplicates
    $chk = $conn->prepare("SELECT COUNT(*) FROM candidates WHERE email=:e OR nic=:n");
    $chk->execute([':e'=>$email, ':n'=>$nic]);
    if ((int)$chk->fetchColumn() > 0) {
      $error = "This email or NIC is already registered.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("
        INSERT INTO candidates (full_name, address, dob, nic, email, phone, password_hash)
        VALUES (:fn,:ad,:dob,:nic,:em,:ph,:pw)
      ");
      $stmt->execute([
        ':fn'=>$full_name, ':ad'=>$address, ':dob'=>$dob, ':nic'=>$nic,
        ':em'=>$email, ':ph'=>$phone, ':pw'=>$hash
      ]);

      $success = "Registered successfully! You can login now.";
    }
  }
}
?>
<?php include __DIR__ . "/../includes/header.php"; ?>

<h1>Candidate Registration</h1>
<p style="color:#5A6A92; max-width:820px;">
  To protect your document privacy, please create an account before uploading your CV/Passport/NIC/Certificates.
</p>

<?php if($success): ?>
  <div class="card" style="border-color:rgba(60,255,170,0.25); background:rgba(60,255,170,0.08);">
    <?php echo htmlspecialchars($success); ?>
    <div style="margin-top:10px;">
      <a class="btn" href="login.php">Go to Login</a>
    </div>
  </div>
<?php endif; ?>

<?php if($error): ?>
  <div class="card" style="border-color:rgba(255,92,122,0.6); background:rgba(255,92,122,0.10);">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<div class="card">
  <form class="form" method="POST">
    <input name="full_name" placeholder="Full Name *" required>
    <input name="address" placeholder="Address *" required>

    <label style="color:#5A6A92; font-weight:700;">Date of Birth *</label>
    <input type="date" name="dob" required>

    <input name="nic" placeholder="NIC Number *" required>
    <input type="email" name="email" placeholder="Email *" required>
    <input name="phone" placeholder="Phone Number *" required>
    <input type="password" name="password" placeholder="Create Password *" required>

    <label style="display:flex; gap:10px; align-items:flex-start; color:#5A6A92;">
      <input type="checkbox" name="agree" required style="width:auto; margin-top:4px;">
      <span>
        I agree that Atheek Enterprises may securely store my documents for recruitment purposes.
        Documents will be accessed only by authorized staff.
      </span>
    </label>

    <button class="btn" type="submit">Register</button>
    <a class="btn btn-soft" href="login.php">Already registered? Login</a>
  </form>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>