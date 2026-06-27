<?php

declare(strict_types=1);

return [
    'app_name' => 'SJC ERP',
    'college_name' => "St. Joseph's College of Arts & Science (Autonomous), Cuddalore",
    'base_url' => '/NewERP',
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'dbname' => 'sjc_erp',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'gemini' => [
        'api_key' => getenv('GEMINI_API_KEY') ?: '',
        'endpoint' => getenv('GEMINI_ENDPOINT') ?: '',
    ],
];
