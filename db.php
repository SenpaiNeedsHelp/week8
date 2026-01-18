<?php
$host = "localhost";
$dbname = "NP03CY4A240042";
$user = "NP03CY4A240042";
$pass = "VUGE5TyGwt";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}