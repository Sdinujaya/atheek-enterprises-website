<?php
// includes/permissions.php

function current_role(): string {
  return $_SESSION['user']['role'] ?? '';
}

function is_manager(): bool {
  $r = current_role();
  return in_array($r, ['ceo','executive_manager','marketing_manager'], true);
}

function access_denied_page(string $title, string $message): void {
  // Minimal styled HTML page matching your admin theme
  $back = $_SERVER['HTTP_REFERER'] ?? 'dashboard.php';

  echo '<!DOCTYPE html><html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=12">
    <link rel="stylesheet" href="../assets/css/admin.css?v=12">
  </head><body>';

  echo '<main class="container" style="padding:26px 0;">
    <div class="card" style="max-width:820px; margin:40px auto; padding:22px;">

      <div style="display:flex; gap:12px; align-items:flex-start;">
        <div class="ae-modal-icon" style="width:54px;height:54px;border-radius:18px;">🔒</div>

        <div style="min-width:0;">
          <div style="font-weight:900; font-size:22px; margin-top:2px;">'.$title.'</div>
          <div style="color:#cfd3ff; margin-top:8px; line-height:1.6;">'.$message.'</div>

          <div class="notice" style="margin-top:14px;">
            <div class="icon">ℹ️</div>
            <div>
              <div class="title">Why you’re seeing this</div>
              <div class="text">This action is restricted to CEO / Executive Manager / Marketing Manager.</div>
            </div>
          </div>

          <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;">
            <a class="btn" href="'.htmlspecialchars($back).'" style="background:#2b335c;">← Go Back</a>
            <a class="btn" href="dashboard.php">Dashboard</a>
          </div>
        </div>
      </div>

    </div>
  </main></body></html>';
  exit;
}

function require_manager(): void {
  if (!is_manager()) {
    http_response_code(403);
    access_denied_page(
      "Access Denied 🚫",
      "You’re logged in with <b>View-Only</b> permissions. Please contact a manager if you need editing access."
    );
  }
}