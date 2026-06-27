<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$_SESSION = [];
session_destroy();
session_start();
set_flash('success', 'You have been logged out.');
redirect('index.php');
