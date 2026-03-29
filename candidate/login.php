<?php
require __DIR__ . "/../config/db.php";
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT * FROM candidates WHERE email=:e LIMIT 1");
  $stmt->execute([':e'=>$email]);
  $c = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($c && password_verify($password, $c['password_hash'])) {
    $_SESSION['candidate'] = [
      'id' => $c['id'],
      'name' => $c['full_name'],
      'email' => $c['email']
    ];
    header("Location: upload.php");
    exit;
  } else {
    $error = "Invalid email or password!";
  }
}
?>
<?php include __DIR__ . "/../includes/header.php"; ?>

<h1>Candidate Login</h1>

<?php if($error): ?>
  <div class="card" style="border-color:rgba(255,92,122,0.6); background:rgba(255,92,122,0.10);">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<div class="card">
  <form class="form" method="POST">
    <input type="email" name="email" placeholder="Email *" required>
    <input type="password" name="password" placeholder="Password *" required>
    <button class="btn" type="submit">Login</button>
    <a class="btn btn-soft" href="register.php">Create Account</a>
  </form>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>