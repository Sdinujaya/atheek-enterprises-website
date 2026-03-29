<?php
require __DIR__ . "/config/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(404); exit("Not found"); }

$stmt = $conn->prepare("SELECT image FROM jobs WHERE id=:id LIMIT 1");
$stmt->execute([':id'=>$id]);
$image = $stmt->fetchColumn();

if (!$image) { http_response_code(404); exit("Not found"); }

$filePath = __DIR__ . "/uploads/jobs/" . basename($image);
if (!file_exists($filePath)) { http_response_code(404); exit("Not found"); }

header("Content-Type: image/png");
header("X-Content-Type-Options: nosniff");
readfile($filePath);
exit;