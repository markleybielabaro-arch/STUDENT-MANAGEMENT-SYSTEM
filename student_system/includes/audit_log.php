<?php
require_once 'db.php';
require_once 'includes/functions.php';
require_login();
if(!is_admin()){ header('Location: dashboard.php'); exit; }

$stmt = $pdo->query("SELECT a.*, u.username FROM audit_logs a LEFT JOIN users u ON a.user_id=u.id ORDER BY a.created_at DESC LIMIT 200");
$logs = $stmt->fetchAll();
include 'includes/header.php';
?>

<div class="card p-3">
  <h5>Audit Logs (last 200)</h5>
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>#</th><th>User</th><th>Action</th><th>Details</th><th>When</th></tr></thead>
      <tbody>
      <?php foreach($logs as $i=>$l): ?>
        <tr>
          <td><?php echo $i+1; ?></td>
          <td><?php echo e($l['username'] ?? 'system'); ?></td>
          <td><?php echo e($l['action']); ?></td>
          <td><?php echo e($l['details']); ?></td>
          <td><?php echo e($l['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
