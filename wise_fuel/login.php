<?php
require_once __DIR__ . '/config.php';
if (!empty($_SESSION['user_id'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id,name,password_hash FROM users WHERE email=?');
    $stmt->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id']; $_SESSION['user_name'] = $user['name'];
        redirect('dashboard.php');
    }
    $error = 'Incorrect email or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in | WISE FUEL</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-page"><section class="auth-card"><a class="brand auth-brand" href="index.php"><span class="brand-mark">WF</span><span>WISE <b>FUEL</b><small>Fleet expense manager</small></span></a><div class="eyebrow">WELCOME BACK</div><h1>Sign in to WISE FUEL</h1><p class="muted">Access your transport fuel and expense records.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address</label><input type="email" name="email" required autofocus><label>Password</label><input type="password" name="password" required><button class="btn primary full">Sign in</button></form><p class="auth-switch">New to WISE FUEL? <a href="register.php">Create an account</a></p></section></body></html>
