<?php
require __DIR__ . "/config/db.php";

// Set your admin login
$name = "Admin";
$email = "admin@agency.com";
$password = "Admin@123";
$role = "admin";

// Create password hash
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert or update (if email already exists)
$stmt = $conn->prepare("SELECT id FROM users WHERE email = :e LIMIT 1");
$stmt->execute([':e' => $email]);
$exists = $stmt->fetch(PDO::FETCH_ASSOC);

if ($exists) {
  $upd = $conn->prepare("UPDATE users SET name=:n, password_hash=:h, role=:r WHERE email=:e");
  $upd->execute([':n'=>$name, ':h'=>$hash, ':r'=>$role, ':e'=>$email]);
  echo "✅ Admin updated! Email: $email Password: $password";
} else {
  $ins = $conn->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (:n,:e,:h,:r)");
  $ins->execute([':n'=>$name, ':e'=>$email, ':h'=>$hash, ':r'=>$role]);
  echo "✅ Admin created! Email: $email Password: $password";
}