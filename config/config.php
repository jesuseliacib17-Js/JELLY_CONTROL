<?php
return [
  'db' => [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'name' => getenv('DB_NAME') ?: 'jelly_control_db',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
    'charset' => 'utf8mb4',
  ],
  'app' => [
    'base_url' => getenv('BASE_URL') ?: '/',
  ],
  'mail' => [
    'from' => getenv('MAIL_FROM') ?: 'no-reply@localhost',
    'from_name' => getenv('MAIL_FROM_NAME') ?: 'JELLY CONTROL',
  ],
];
