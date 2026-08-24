<?php
// db.php
// Central PDO connection file. Every page includes this at the top:
//   require_once 'db.php';   (or '../db.php' depending on folder depth)

$host = 'localhost';
$dbname = 'covid_booking_system';
$username = 'root';   // default XAMPP MySQL user
$password = '';       // default XAMPP MySQL password is blank

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw errors instead of failing silently
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // return rows as associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                 // use real prepared statements
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Also start the session here since almost every page needs it
// for login checks (admin/hospital/patient).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}