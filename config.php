<?php

session_start();

/* =========================
   DATABASE CONNECTION
========================= */

$host = 'localhost';
$dbname = 'flight_focus';
$dbuser = 'root';
$dbpass = '';

try {

    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3307;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    die(
        "Database connection failed: " .
        htmlspecialchars($e->getMessage())
    );

}


/* =========================
   SESSION VARIABLES
========================= */

$user = $_SESSION['user'] ?? null;

$message = '';
$messageType = '';