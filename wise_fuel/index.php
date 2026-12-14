<?php
require_once __DIR__ . '/config.php';
redirect(!empty($_SESSION['user_id']) ? 'dashboard.php' : 'login.php');
