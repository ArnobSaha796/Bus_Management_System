<?php
/**
 * MySQL Database Connection (PDO) — AIUB Bus Management System
 * Default XAMPP Settings: Host = 127.0.0.1, User = root, Password = (empty), DB = aiub_bms
 * Includes automatic first-run schema & seed installer so the project works immediately
 * in XAMPP even before manually importing database/aiub_bms.sql in phpMyAdmin!
 */

define('DB_HOST', getenv('BMS_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('BMS_DB_PORT') ?: '3306');
define('DB_NAME', getenv('BMS_DB_NAME') ?: 'aiub_bms');
define('DB_USER', getenv('BMS_DB_USER') ?: 'root');
define('DB_PASS', getenv('BMS_DB_PASS') !== false ? getenv('BMS_DB_PASS') : '');

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        // Verify that the users table exists; if empty/missing, auto-import aiub_bms.sql
        $check = $pdo->query("SHOW TABLES LIKE 'users'")->fetchColumn();
        if (!$check) {
            auto_initialize_database($pdo);
        }
    } catch (PDOException $e) {
        // If database 'aiub_bms' does not exist yet in XAMPP MySQL, create & seed it automatically
        try {
            $serverDsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';
            $pdo = new PDO($serverDsn, DB_USER, DB_PASS, $options);
            auto_initialize_database($pdo);
            $pdo->exec('USE `' . DB_NAME . '`');
        } catch (PDOException $inner) {
            http_response_code(500);
            die(
                '<div style="font-family:sans-serif;max-width:640px;margin:48px auto;padding:24px;border:1px solid #fecaca;background:#fef2f2;border-radius:10px;color:#991b1b;">'
                . '<h2 style="margin-top:0;">MySQL Database Connection Error</h2>'
                . '<p>Please make sure <strong>MySQL</strong> is started in your <strong>XAMPP Control Panel</strong>.</p>'
                . '<p style="font-size:13px;color:#7f1d1d;">Details: ' . htmlspecialchars($inner->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>'
                . '</div>'
            );
        }
    }

    return $pdo;
}

function auto_initialize_database(PDO $pdo): void
{
    $sqlFile = __DIR__ . '/../database/aiub_bms.sql';
    if (!is_file($sqlFile)) {
        return;
    }

    $sql = (string)file_get_contents($sqlFile);
    // Remove full-line SQL comments before splitting statements
    $lines = preg_split('/\R/', $sql);
    $cleanLines = [];
    foreach ($lines as $line) {
        $trimmed = ltrim($line);
        if ($trimmed === '' || substr($trimmed, 0, 2) === '--') {
            continue;
        }
        $cleanLines[] = $line;
    }
    $cleanSql = implode("\n", $cleanLines);

    // Execute statements sequentially
    $statements = explode(";\n", $cleanSql);
    foreach ($statements as $stmt) {
        $stmt = trim($stmt);
        if ($stmt !== '') {
            $pdo->exec($stmt);
        }
    }
}
