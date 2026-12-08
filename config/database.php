<?php
/**
 * CampusPulse database configuration.
 * XAMPP defaults are used for a local development installation.
 * Change these values if your MySQL account uses a password or a different port.
 */
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'campuspulse';
const DB_USER = 'root';
const DB_PASS = '';
const DB_TIMEZONE_OFFSET = '+06:00'; // Bangladesh Standard Time for the supplied campus demo dates

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET time_zone = '" . DB_TIMEZONE_OFFSET . "'");

    return $pdo;
}
