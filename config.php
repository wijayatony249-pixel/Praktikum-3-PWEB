<?php
return [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_port' => getenv('DB_PORT') ?: '3306',
    'db_name' => getenv('DB_NAME') ?: 'kafe_db',
    'db_user' => getenv('DB_USER') ?: 'kafe_user',
    'db_pass' => getenv('DB_PASS') ?: 'ganti_password_kuat',
    'charset' => 'utf8mb4',
];
