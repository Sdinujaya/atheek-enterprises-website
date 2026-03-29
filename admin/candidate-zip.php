<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$candidateId = (int)($_GET['candidate_id'] ?? 0);
if ($candidateId <= 0) { http_response_code(404); die("Candidate not found."); }

// candidate
$stmt = $conn->prepare("SELECT full_name, nic FROM candidates WHERE id=:id LIMIT 1");
$stmt->execute([':id'=>$candidateId]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$c){ http_response_code(404); die("Candidate not found."); }

// docs
$docStmt = $conn->prepare("SELECT * FROM candidate_documents WHERE candidate_id=:id ORDER BY uploaded_at DESC");
$docStmt->execute([':id'=>$candidateId]);
$docs = $docStmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($docs)) { die("No documents to zip."); }

$baseDir = __DIR__ . "/../uploads/candidates/" . $candidateId;
if (!is_dir($baseDir)) { die("Files folder missing."); }

$zip = new ZipArchive();
$tmpZip = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "candidate_" . $candidateId . "_" . time() . ".zip";

if ($zip->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
  die("Could not create ZIP.");
}

foreach ($docs as $d) {
  $path = $baseDir . "/" . $d['stored_name'];
  if (file_exists($path)) {
    // nice name inside zip
    $safeName = preg_replace('/[^A-Za-z0-9_\-\.]+/', '_', $d['doc_type'] . "_" . $d['original_name']);
    $zip->addFile($path, $safeName);
  }
}

$zip->close();

$zipName = "Atheek_Candidate_" . preg_replace('/\s+/', '_', $c['full_name']) . "_" . $c['nic'] . ".zip";

header("Content-Type: application/zip");
header('Content-Disposition: attachment; filename="' . $zipName . '"');
header("Content-Length: " . filesize($tmpZip));
header("X-Content-Type-Options: nosniff");

readfile($tmpZip);
@unlink($tmpZip);
exit;