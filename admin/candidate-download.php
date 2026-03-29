<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$docId = (int)($_GET['doc_id'] ?? 0);
if ($docId <= 0) { http_response_code(404); die("File not found."); }

// get doc
$stmt = $conn->prepare("
  SELECT d.*, c.id AS candidate_id
  FROM candidate_documents d
  JOIN candidates c ON c.id = d.candidate_id
  WHERE d.id = :id
  LIMIT 1
");
$stmt->execute([':id'=>$docId]);
$d = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$d){ http_response_code(404); die("File not found."); }

$candidateId = (int)$d['candidate_id'];
$storedName  = $d['stored_name'];
$original    = $d['original_name'];

// physical path
$filePath = __DIR__ . "/../uploads/candidates/" . $candidateId . "/" . $storedName;

if (!file_exists($filePath)) {
  http_response_code(404);
  die("File missing on server.");
}

// Force download (PDF only)
header("Content-Type: application/pdf");
header('Content-Disposition: attachment; filename="' . basename($original) . '"');
header("Content-Length: " . filesize($filePath));
header("X-Content-Type-Options: nosniff");

readfile($filePath);
exit;