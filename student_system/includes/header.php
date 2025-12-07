<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'functions.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Records — University</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root {
    --brand: #0b67b2;
    --muted: #6c757d;
}

body {
    background: #f1f5f9;
    font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
    margin: 0;
}

.sidebar {
    width: 260px;
    background: #fff;
    border-right: 1px solid #e7eef7;
    min-height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding-bottom: 60px;
    z-index: 1000;
    transition: all 0.3s;
}

.sidebar .brand {
    background: linear-gradient(90deg, var(--brand), #2b9fff);
    color: #fff;
    padding: 18px;
    font-weight: 700;
    font-size: 18px;
    text-align: center;
}

.nav-link {
    color: #2c3e50;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 2px;
    transition: all 0.2s;
}

.nav-link.active {
    background: rgba(11,103,178,0.08);
    border-left: 4px solid var(--brand);
    font-weight: 600;
}

.topbar {
    background: #fff;
    border-bottom: 1px solid #e7eef7;
    padding: 12px 18px;
    margin-left: 260px;
    position: sticky;
    top: 0;
    z-index: 900;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
}

.content {
    padding: 20px;
    margin-left: 260px;
}

.card {
    border-radius: 10px;
    box-shadow: 0 4px 14px rgba(24,39,75,0.04);
}

.student-photo {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e9eef6;
}

.table thead th {
    background: linear-gradient(90deg, var(--brand), #2b9fff);
    color: #fff;
    border: 0;
}

.footer-note {
    color: var(--muted);
    font-size: 13px;
    margin-top: 12px;
    text-align: center;
}

@media(max-width:991px) {
    .sidebar {
        left: -260px;
        width: 220px;
        position: fixed;
        z-index: 1100;
    }
    .sidebar.show { left: 0; }
    .topbar, .content { margin-left: 0; }
    .topbar form { flex-direction: column; gap: 10px; }
    .topbar form .form-select, .topbar form .form-control, .topbar form button { width: 100% !important; }
}

@media(max-width:576px){
    .student-photo { width: 36px; height: 36px; }
}
</style>
</head>
<body>

<div class="d-flex">

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebarMenu">
    <div class="brand">UEP Student System</div>
      <div class="brand">INFORMATION TECHNOLOGY DEPARMENT</div>
    <nav class="nav flex-column p-3">
      <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='dashboard.php') echo 'active'; ?>" href="dashboard.php">Dashboard</a>
      <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='students.php') echo 'active'; ?>" href="students.php">Manage Students</a>
      <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='add_student.php') echo 'active'; ?>" href="add_student.php">Add Student</a>
      <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='view_announcements.php') echo 'active'; ?>" href="view_announcements.php">Announcements</a>
      <?php if(is_admin()): ?>
        <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='audit_log.php') echo 'active'; ?>" href="audit_log.php">Audit Logs</a>
      <?php endif; ?>
      <a class="nav-link" href="logout.php">Logout</a>
    </nav>
    <div class="p-3 footer-note">Student Record System • Local</div>
  </aside>

  <!-- Main Content -->
  <main class="flex-grow-1">

    <!-- Topbar -->
    <header class="topbar">
      <div class="d-flex align-items-center mb-2 mb-md-0">
        <button id="sidebarToggle" class="btn btn-outline-secondary me-3 d-md-none">☰ Menu</button>
        <form class="d-flex flex-wrap w-100" method="get" action="students.php" role="search">
          <input name="q" class="form-control me-2 mb-2 mb-md-0" placeholder="Search students by name or ID..." value="<?php echo e($_GET['q'] ?? ''); ?>">
          <select name="filter_block" class="form-select me-2 mb-2 mb-md-0" style="width:120px">
            <option value="">All Blocks</option>
            <?php foreach(range('A','Z') as $b): ?>
              <option value="<?php echo $b?>" <?php if(isset($_GET['filter_block']) && $_GET['filter_block']==$b) echo 'selected'; ?>><?php echo $b?></option>
            <?php endforeach;?>
          </select>
          <button class="btn btn-primary" type="submit">Search</button>
        </form>
      </div>
      <div>
        <?php if(isset($_SESSION['user'])): ?>
          <div class="d-inline-block text-end me-3">
            <div style="font-size:14px"><?php echo e($_SESSION['user']['full_name'] ?? ''); ?></div>
            <div style="font-size:12px;color:var(--muted)"><?php echo e($_SESSION['user']['role'] ?? ''); ?></div>
          </div>
        <?php endif;?>
      </div>
    </header>

    <div class="content container-fluid">
