<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: employees.php"); exit; }

$stmt = $conn->prepare("
  SELECT id, employee_id, name, name_initials, address, phone, nic, dob, email, role
  FROM users
  WHERE id=:id
  LIMIT 1
");
$stmt->execute([':id'=>$id]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$u){ header("Location: employees.php"); exit; }

$success = "";
$error = "";

// Age calculation (DOB)
function calc_age($dob){
  if(!$dob) return "";
  try{
    $d = new DateTime($dob);
    $now = new DateTime();
    return $now->diff($d)->y;
  }catch(Exception $e){
    return "";
  }
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name'] ?? '');
  $name_initials = trim($_POST['name_initials'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $nic = trim($_POST['nic'] ?? '');
  $dob = trim($_POST['dob'] ?? '');

  $email = trim($_POST['email'] ?? '');
  $role = trim($_POST['role'] ?? 'clerk');
  $newpass = trim($_POST['new_password'] ?? '');

  if($name==='' || $name_initials==='' || $address==='' || $phone==='' || $nic==='' || $dob==='' || $email===''){
    $error = "Please fill all required fields.";
  } else {
    // Prevent duplicate NIC (except this user)
    $chk = $conn->prepare("SELECT COUNT(*) FROM users WHERE nic=:nic AND id<>:id");
    $chk->execute([':nic'=>$nic, ':id'=>$id]);
    if ((int)$chk->fetchColumn() > 0) {
      $error = "This NIC number already exists for another employee.";
    } else {

      if($newpass !== ''){
        $hash = password_hash($newpass, PASSWORD_DEFAULT);
        $upd = $conn->prepare("
          UPDATE users
          SET name=:n, name_initials=:ni, address=:ad, phone=:ph, nic=:nic, dob=:dob,
              email=:e, role=:r, password_hash=:p
          WHERE id=:id
        ");
        $upd->execute([
          ':n'=>$name, ':ni'=>$name_initials, ':ad'=>$address, ':ph'=>$phone,
          ':nic'=>$nic, ':dob'=>$dob, ':e'=>$email, ':r'=>$role, ':p'=>$hash,
          ':id'=>$id
        ]);
      } else {
        $upd = $conn->prepare("
          UPDATE users
          SET name=:n, name_initials=:ni, address=:ad, phone=:ph, nic=:nic, dob=:dob,
              email=:e, role=:r
          WHERE id=:id
        ");
        $upd->execute([
          ':n'=>$name, ':ni'=>$name_initials, ':ad'=>$address, ':ph'=>$phone,
          ':nic'=>$nic, ':dob'=>$dob, ':e'=>$email, ':r'=>$role,
          ':id'=>$id
        ]);
      }

      $success = "Updated successfully!";

      // reload updated row
      $stmt->execute([':id'=>$id]);
      $u = $stmt->fetch(PDO::FETCH_ASSOC);
    }
  }
}

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Edit Employee</h1>
  <a class="btn" href="employees.php" style="background:#2b335c;">← Back</a>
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
  <p style="color:#cfd3ff; margin:0;">
    <b>Employee ID:</b> <?php echo htmlspecialchars($u['employee_id']); ?>
    <?php if(!empty($u['dob'])): ?>
      <span style="margin-left:12px;"><b>Age:</b> <?php echo htmlspecialchars(calc_age($u['dob'])); ?></span>
    <?php endif; ?>
  </p>

  <form class="form" method="POST" style="margin-top:14px;">
    <input name="name" value="<?php echo htmlspecialchars($u['name'] ?? ''); ?>" placeholder="Full Name *" required>
    <input name="name_initials" value="<?php echo htmlspecialchars($u['name_initials'] ?? ''); ?>" placeholder="Name with Initials *" required>
    <input name="address" value="<?php echo htmlspecialchars($u['address'] ?? ''); ?>" placeholder="Home Address *" required>
    <input name="phone" value="<?php echo htmlspecialchars($u['phone'] ?? ''); ?>" placeholder="Contact Number *" required>
    <input name="nic" value="<?php echo htmlspecialchars($u['nic'] ?? ''); ?>" placeholder="NIC Number *" required>

    <label style="color:#cfd3ff; font-weight:700;">Date of Birth *</label>
    <input type="date" name="dob" value="<?php echo htmlspecialchars($u['dob'] ?? ''); ?>" required>

    <input name="email" value="<?php echo htmlspecialchars($u['email'] ?? ''); ?>" placeholder="Employee Email *" required>

    <select name="role">
      <option value="clerk" <?php if(($u['role'] ?? '')==='clerk') echo "selected"; ?>>Clerk (View Only)</option>
      <option value="marketing_manager" <?php if(($u['role'] ?? '')==='marketing_manager') echo "selected"; ?>>Marketing Manager</option>
      <option value="executive_manager" <?php if(($u['role'] ?? '')==='executive_manager') echo "selected"; ?>>Executive Manager</option>
      <option value="ceo" <?php if(($u['role'] ?? '')==='ceo') echo "selected"; ?>>CEO</option>
      <option value="admin" <?php if(($u['role'] ?? '')==='admin') echo "selected"; ?>>Admin</option>
    </select>

    <input name="new_password" placeholder="New Password (leave empty to keep current)">

    <button class="btn" type="submit">Save Changes</button>
  </form>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>