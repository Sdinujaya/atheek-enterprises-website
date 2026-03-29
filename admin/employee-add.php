<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$success = "";
$error = "";
$generatedPassword = "";
$generatedEmail = "";
$generatedEmpId = "";

function next_emp_id(PDO $conn): string {
  $last = $conn->query("SELECT employee_id FROM users WHERE employee_id IS NOT NULL ORDER BY id DESC LIMIT 1")->fetchColumn();
  if (!$last) return "AE-0002";
  $num = (int)preg_replace('/\D+/', '', $last);
  $num++;
  return "AE-" . str_pad((string)$num, 4, "0", STR_PAD_LEFT);
}

function random_password(int $len=10): string {
  $chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#";
  $out = "";
  for ($i=0; $i<$len; $i++) $out .= $chars[random_int(0, strlen($chars)-1)];
  return $out;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $name_initials = trim($_POST['name_initials'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $nic = trim($_POST['nic'] ?? '');
  $dob = trim($_POST['dob'] ?? '');
  $role = trim($_POST['role'] ?? 'clerk');

  if ($name === '' || $name_initials === '' || $address === '' || $phone === '' || $nic === '' || $dob === '') {
    $error = "Please fill all fields.";
  } else {
    // prevent duplicate NIC
    $chk = $conn->prepare("SELECT COUNT(*) FROM users WHERE nic=:nic");
    $chk->execute([':nic'=>$nic]);
    if ((int)$chk->fetchColumn() > 0) {
      $error = "This NIC number already exists.";
    } else {
      $generatedEmpId = next_emp_id($conn);

      // Generate employee email (change domain if needed)
      $domain = "atheekenterprises.lk";
      $generatedEmail = strtolower(str_replace('-', '', $generatedEmpId)) . "@".$domain;

      $generatedPassword = random_password(10);
      $hash = password_hash($generatedPassword, PASSWORD_DEFAULT);

      $stmt = $conn->prepare("
        INSERT INTO users (employee_id, name, name_initials, address, phone, nic, dob, email, password_hash, role)
        VALUES (:eid,:n,:ni,:ad,:ph,:nic,:dob,:em,:pw,:role)
      ");
      $stmt->execute([
        ':eid'=>$generatedEmpId,
        ':n'=>$name,
        ':ni'=>$name_initials,
        ':ad'=>$address,
        ':ph'=>$phone,
        ':nic'=>$nic,
        ':dob'=>$dob,
        ':em'=>$generatedEmail,
        ':pw'=>$hash,
        ':role'=>$role
      ]);

      $success = "Employee created successfully! Copy credentials now (shown only once).";
    }
  }
}

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Add Employee</h1>
  <a class="btn" href="employees.php" style="background:#2b335c;">← Back</a>
</div>

<?php if($success): ?>
  <div class="card" style="border-color:rgba(60,255,170,0.25); background:rgba(60,255,170,0.08);">
    <b><?php echo htmlspecialchars($success); ?></b><br><br>
    <div><b>Employee ID:</b> <?php echo htmlspecialchars($generatedEmpId); ?></div>
    <div><b>Email:</b> <?php echo htmlspecialchars($generatedEmail); ?></div>
    <div><b>Password:</b> <?php echo htmlspecialchars($generatedPassword); ?></div>
  </div>
<?php endif; ?>

<?php if($error): ?>
  <div class="card" style="border-color:rgba(255,92,122,0.6); background:rgba(255,92,122,0.10);">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<div class="card">
  <form class="form" method="POST">
    <input name="name" placeholder="Employee Full Name *" required>
    <input name="name_initials" placeholder="Name with Initials * (e.g., A.B. Perera)" required>
    <input name="address" placeholder="Home Address *" required>
    <input name="phone" placeholder="Contact Number *" required>
    <input name="nic" placeholder="NIC Number *" required>

    <label style="color:#cfd3ff; font-weight:700;">Date of Birth *</label>
    <input type="date" name="dob" required>

    <select name="role">
      <option value="clerk">Clerk (View Only)</option>
      <option value="marketing_manager">Marketing Manager (Full Access)</option>
      <option value="executive_manager">Executive Manager (Full Access)</option>
      <option value="ceo">CEO (Full Access)</option>
    </select>

    <button class="btn" type="submit">Create Employee</button>
  </form>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>