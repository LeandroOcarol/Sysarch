<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $password = $_POST["password"];

    if (empty($id) || empty($password)) {
        $_SESSION["error"] = "Please fill in all fields.";
        header("Location: ../index.php");
        exit();
    }

    try {
        require_once "dbh.inc.php";

        if ($id === "admin" && $password === "admin123") {
            session_regenerate_id(true);
            $_SESSION["id"] = 0;
            $_SESSION["role"] = "admin";
            $_SESSION["admin_user"] = "admin";
            $_SESSION["admin_name"] = "CCS Administrator";
            header("Location: ../admin.php");
            exit();
        }

        $query = "SELECT * FROM students WHERE id = ? OR id_number = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$id, $id]);

        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student && password_verify($password, $student["student_password"])) {
            session_regenerate_id(true);
            $_SESSION["id"] = $student["id"];
            $_SESSION["role"] = "student";
            $_SESSION["id_number"] = $student["id_number"];
            $_SESSION["first_name"] = $student["first_name"];
            $_SESSION["last_name"] = $student["last_name"];
            header("Location: ../home.php");
            exit();
        } else {
            $_SESSION["error"] = "Invalid credentials. Please try again.";
            header("Location: ../index.php");
            exit();
        }

    } catch (PDOException $e) {
        $_SESSION["error"] = "Something went wrong. Please try again.";
        header("Location: ../index.php");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}