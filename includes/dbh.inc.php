<?php

$db = "mysql:host=127.0.0.1;port=3307;dbname=monitoring_system";
$dbusername = "root";
$dbpassword = ""; // set this to your MySQL password if root is password-protected

try {
    $pdo = new PDO($db, $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    require_once __DIR__ . "/dbInit.inc.php";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}