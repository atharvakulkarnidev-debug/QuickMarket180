<?php

// Copy this file to config/db.php and update the credentials
// for your local XAMPP/MySQL environment.

const DB_HOST = 'localhost';
const DB_NAME = 'quickmarket180';
const DB_USER = 'root';
const DB_PASS = 'YOUR_DATABASE_PASSWORD';

function db(): PDO
{
    static $pdo;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}