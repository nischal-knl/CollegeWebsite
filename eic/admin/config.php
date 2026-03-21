<?php
declare(strict_types=1);

/**
 * Admin configuration and database connection.
 * Update DB credentials if your local setup differs.
 */

const DB_HOST = '127.0.0.1';
const DB_NAME = 'eic';
const DB_USER = 'root';
const DB_PASS = '';
const DB_PORT = 3306;

/**
 * Create and return a PDO connection.
 */
function get_pdo(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
