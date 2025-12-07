<?php
require_once 'db.php';
require_once 'includes/functions.php';
require_login();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch();
if(!$s) { header('Location: students.php'); exit; }

include 'includes/header.php';
?>

<div class="card p-3">
  <div class="d-flex align-items-center">
    <img src="uploads/<?php echo e($s['photo'] ?? 'default.png'); ?>" class="student-photo me-3">
    <div>
      <h4><?php echo e($s['name']); ?></h4>
      <div class="text-muted">Block: <?php echo e($s['block']); ?> • Age: <?php echo e($s['age']); ?></div>
    </div>
  </div>

  <hr>
  <h5>Grades</h5>
  <table class="table w-50">
    <tr><th>Prelim</th><td><?php echo e($s['prelim']); ?></td></tr>
    <tr><th>Midterm</th><td><?php echo e($s['midterm']); ?></td></tr>
    <tr><th>Final</th><td><?php echo e($s['final']); ?></td></tr>
    <tr><th>Average</th><td><?php echo e(calc_avg($s['prelim'],$s['midterm'],$s['final'])); ?></td></tr>
  </table>

  <a class="btn btn-sm btn-warning" href="edit_student.php?id=<?php echo $s['id'];?>">Edit</a>
  <a class="btn btn-sm btn-danger" href="delete_student.php?id=<?php echo $s['id'];?>" onclick="return confirm('Delete?')">Delete</a>
</div>

<?php include 'includes/footer.php'; ?>
