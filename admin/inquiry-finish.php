<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
  $stmt = $conn->prepare("UPDATE inquiries SET status='Finished', replied_at=NOW() WHERE id=:id");
  $stmt->execute([':id' => $id]);
}

header("Location: inquiries.php");
exit;