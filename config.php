<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

define('DB_HOST', 'localhost');
define('DB_NAME', 'student_result_system');
define('DB_USER', 'root');
define('DB_PASS', '');

$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
$projectRoot = realpath(__DIR__) ?: __DIR__;
$normalizedDocumentRoot = str_replace('\\', '/', $documentRoot);
$normalizedProjectRoot = str_replace('\\', '/', $projectRoot);
$baseUrl = '';

if ($normalizedDocumentRoot !== '' && strpos($normalizedProjectRoot, $normalizedDocumentRoot) === 0) {
    $baseUrl = substr($normalizedProjectRoot, strlen($normalizedDocumentRoot));
}

define('BASE_URL', rtrim(str_replace('\\', '/', $baseUrl), '/'));

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    die('Database connection failed. Import the SQL file and verify your MySQL credentials in config.php.');
}
