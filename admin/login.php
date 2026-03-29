<?php
require __DIR__ . "/../config/db.php";
session_start();

// If already logged in (any allowed employee role), go to dashboard
$allowedRoles = ['ceo','executive_manager','marketing_manager','clerk','admin'];
if (isset($_SESSION['user']) && in_array($_SESSION['user']['role'] ?? '', $allowedRoles, true)) {
  header("Location: dashboard.php");
  exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = :e LIMIT 1");
  $stmt->execute([':e' => $email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password_hash']) && in_array($user['role'], $allowedRoles, true)) {

    $_SESSION['user'] = [
      'id' => $user['id'],
      'employee_id' => $user['employee_id'] ?? null,
      'name' => $user['name'],
      'role' => $user['role']
    ];

    header("Location: dashboard.php");
    exit;

  } else {
    $error = "Invalid email or password!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Atheek Enterprises - Admin Login</title>

  <link rel="stylesheet" href="../assets/css/style.css?v=12">
  <link rel="stylesheet" href="../assets/css/admin.css?v=12">
</head>
<body>

<main class="container" style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:28px 0;">
  <div class="card" style="width:min(520px, 92%); padding:22px;">

    <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
      <img src="../assets/img/atheek-logo.png?v=12" alt="Atheek Enterprises Logo"
           style="width:54px; height:54px; object-fit:contain; border-radius:14px; padding:8px; background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.10);">
      <div>
        <div style="font-weight:900; font-size:18px;">Atheek Enterprises</div>
        <div style="color:#b8c3ff; font-size:12px; margin-top:3px;">Employee Login</div>
      </div>
    </div>

    <h1 style="font-size:28px; margin-bottom:10px;">Welcome back 👋</h1>
    <p style="color:#b8c3ff; line-height:1.6;">
      Login to access the internal panel.
    </p>

    <?php if($error): ?>
      <div class="card" style="margin-top:14px; border-color:rgba(255,92,122,0.55); background:rgba(255,92,122,0.10);">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form class="form" method="POST" style="margin-top:14px;">
      <input type="email" name="email" placeholder="Employee Email" required>
      <input type="password" name="password" placeholder="Password" required>

      <button class="btn" type="submit" style="width:100%; text-align:center;">
        Login
      </button>

      <a href="../index.php" class="btn" style="width:100%; text-align:center; margin-top:8px; background:#2b335c;">
        ← Back to Website
      </a>
    </form>

  </div>
</main>

</body>
</html>