<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$payload = [
    'marks' => $_POST['marks'] ?? 0,
    'attendance' => $_POST['attendance'] ?? 0,
    'effort' => $_POST['effort'] ?? 'Medium',
    'participation' => $_POST['participation'] ?? 'Medium',
    'fee_status' => $_POST['fee_status'] ?? 'Pending',
];

echo json_encode(generate_ai_insight($payload), JSON_THROW_ON_ERROR);
