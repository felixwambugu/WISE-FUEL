<?php
require_once __DIR__ . '/config.php';
$error = '';
$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter your name, a valid email and a password of at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)');
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            redirect('dashboard.php');
        } catch (PDOException $ex) { $error = 'That email address is already registered.'; }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create account | WISE FUEL</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-page"><section class="auth-card"><a class="brand auth-brand" href="index.php"><span class="brand-mark">WF</span><span>WISE <b>FUEL</b><small>Fleet expense manager</small></span></a><div class="eyebrow">GET STARTED</div><h1>Create your account</h1><p class="muted">Register to manage your vehicles, fuel and operating expenses.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Full name</label><input name="name" required value="<?= e($_POST['name']??'') ?>"><label>Email address</label><input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"><label>Password</label><input type="password" name="password" minlength="8" required><button class="btn primary full">Create account</button></form><p class="auth-switch">Already registered? <a href="login.php">Sign in</a></p></section></body></html>
