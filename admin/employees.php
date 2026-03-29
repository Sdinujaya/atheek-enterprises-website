<?php
require __DIR__ . "/../config/db.php";
require __DIR__ . "/../includes/admin-auth.php";
require __DIR__ . "/../includes/permissions.php";
require_manager();

$employees = $conn->query("
  SELECT id, employee_id, name, name_initials, phone, nic, dob, email, role, created_at
  FROM users
  ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);

function calc_age($dob){
  if(!$dob) return '';
  $d = new DateTime($dob);
  $now = new DateTime();
  return $now->diff($d)->y;
}

include __DIR__ . "/../includes/admin-header.php";
?>

<div class="admin-title">
  <h1>Employees</h1>
  <a class="btn" href="employee-add.php" style="background:#2bd4a6;">+ Add Employee</a>
</div>

<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>Emp ID</th>
        <th>Name</th>
        <th>Initials</th>
        <th>Phone</th>
        <th>NIC</th>
        <th>DOB</th>
        <th>Age</th>
        <th>Email</th>
        <th>Role</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($employees as $e): ?>
        <tr>
          <td><?php echo htmlspecialchars($e['employee_id']); ?></td>
          <td><?php echo htmlspecialchars($e['name']); ?></td>
          <td><?php echo htmlspecialchars($e['name_initials'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($e['phone'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($e['nic'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($e['dob'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars(calc_age($e['dob'] ?? null)); ?></td>
          <td><?php echo htmlspecialchars($e['email']); ?></td>
          <td><?php echo htmlspecialchars($e['role']); ?></td>
          <td style="display:flex; gap:8px; flex-wrap:wrap;">
            <a class="btn" href="employee-edit.php?id=<?php echo (int)$e['id']; ?>">Edit</a>
            <a class="btn" style="background:#ff5c7a;"
               href="employee-delete.php?id=<?php echo (int)$e['id']; ?>"
               data-title="Delete Employee"
               data-confirm="Delete this employee account permanently? This cannot be undone."
               data-danger="1">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . "/../includes/admin-footer.php"; ?>