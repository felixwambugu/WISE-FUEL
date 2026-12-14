<?php
require_once __DIR__ . '/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'Dashboard';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | WISE FUEL</title>
<link rel="stylesheet" href="assets/style.css">
<script defer src="assets/app.js"></script>
</head>
<body>
<div class="app-shell">
<aside class="sidebar">
  <a class="brand" href="dashboard.php"><span class="brand-mark">WF</span><span>WISE <b>FUEL</b><small>Fleet expense manager</small></span></a>
  <div class="nav-label">WORKSPACE</div>
  <nav>
    <a class="nav-link <?= $current==='dashboard.php'?'active':'' ?>" href="dashboard.php">▦ <span>Dashboard</span></a>
    <a class="nav-link <?= $current==='vehicles.php'?'active':'' ?>" href="vehicles.php">▣ <span>Vehicles</span></a>
    <a class="nav-link <?= $current==='fuel.php'?'active':'' ?>" href="fuel.php">⛽ <span>Fuel records</span></a>
    <a class="nav-link <?= $current==='expenses.php'?'active':'' ?>" href="expenses.php">↗ <span>Other expenses</span></a>
    <a class="nav-link <?= $current==='reports.php'?'active':'' ?>" href="reports.php">▤ <span>Reports</span></a>
  </nav>
  <div class="sidebar-bottom"><div class="user-chip"><div class="avatar"><?= e(strtoupper(substr(current_user_name(),0,1))) ?></div><div><strong><?= e(current_user_name()) ?></strong><small>Account</small></div></div><a class="logout" href="logout.php">↪ Sign out</a></div>
</aside>
<main class="main-content">
<header class="topbar"><div><span class="eyebrow">TRANSPORT &amp; LOGISTICS</span><h1><?= e($pageTitle) ?></h1></div><div class="topbar-right"><span class="status-dot"></span><span>System online</span><div class="avatar small"><?= e(strtoupper(substr(current_user_name(),0,1))) ?></div></div></header>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert success"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div><?php endif; ?>
