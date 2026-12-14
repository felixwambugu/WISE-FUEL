<?php
require_once __DIR__ . '/../config.php';
function require_login(): void {
    if (empty($_SESSION['user_id'])) redirect('login.php');
}
function current_user_name(): string {
    return $_SESSION['user_name'] ?? 'User';
}
