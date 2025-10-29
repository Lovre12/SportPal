<?php
// db_connection.php — PDO connection for SportPal (MariaDB/MySQL)

$DB_HOST = '127.0.0.1';  // or 'localhost'
$DB_PORT = '3306';
$DB_NAME = 'sport';      // <-- matches your dump
$DB_USER = 'root';
$DB_PASS = '';           // XAMPP default is empty

$charset = 'utf8mb4';
$dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset={$charset}";

$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
