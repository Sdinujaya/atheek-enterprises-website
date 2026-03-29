<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$docId = (int)($_GET['doc_id'] ?? 0);
$candidateId = (int)($_GET['candidate_id'] ?? 0);

if ($docId <= 0 || $candidateId <= 0) {
  header("Location: candidates.php");
  exit;
}

// get doc record
$stmt = $conn->prepare("SELECT * FROM candidate_documents WHERE id=:id AND candidate_id=:cid LIMIT 1");
$stmt->execute([':id'=>$docId, ':cid'=>$candidateId]);
$d = $stmt->fetch(PDO::FETCH_ASSOC);

if ($d) {
  $filePath = __DIR__ . "/../uploads/candidates/" . $candidateId . "/" . $d['stored_name'];

  // delete file
  if (file_exists($filePath)) {
    @unlink($filePath);
  }

  // delete row
  $del = $conn->prepare("DELETE FROM candidate_documents WHERE id=:id");
  $del->execute([':id'=>$docId]);
}

header("Location: candidate-view.php?id=" . $candidateId);
exit;