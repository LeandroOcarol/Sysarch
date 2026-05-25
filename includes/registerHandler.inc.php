<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $last_name = $_POST["lName"];
    $first_name = $_POST["fName"];
    $middle_name = $_POST["middleName"];
    $password = $_POST["password"];
    $repeat_password = $_POST["repeat_password"];
    $email = $_POST["email"];
    $course = $_POST["course"];
    $course_level = $_POST["courseLevel"];
    $address = $_POST["address"];

    if ($password !== $repeat_password) {
        $_SESSION["error"] = "Passwords do not match. Please try again.";
        header("Location: ../register.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["error"] = "Please enter a valid email address.";
        header("Location: ../register.php");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        require_once "dbh.inc.php";

        $checkStmt = $pdo->prepare("SELECT id FROM students WHERE id = ? OR id_number = ?");
        $checkStmt->execute([$id, $id]);
        if ($checkStmt->fetch()) {
            $_SESSION["error"] = "That ID number is already registered.";
            header("Location: ../register.php");
            exit();
        }

        $checkEmail = $pdo->prepare("SELECT id FROM students WHERE email = ?");
        $checkEmail->execute([$email]);
        if ($checkEmail->fetch()) {
            $_SESSION["error"] = "That email address is already in use.";
            header("Location: ../register.php");
            exit();
        }

        $profile_image = "IMG_Default.jpg";

        $query = "INSERT INTO students (
            id,
            id_number,
            last_name,
            first_name,
            middle_name,
            student_password,
            course,
            course_level,
            email,
            address,
            profile_image,
            session,
            remaining_sessions,
            points
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 30, 30, 0)";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            $id,
            $id,
            $last_name,
            $first_name,
            $middle_name,
            $hashedPassword,
            $course,
            $course_level,
            $email,
            $address,
            $profile_image
        ]);

        $_SESSION["success"] = "Registration successful! You can now log in.";
        header("Location: ../index.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION["error"] = "Something went wrong. Please try again.";
        header("Location: ../register.php");
        exit();
    }
} else {
    header("Location: ../register.php");
}