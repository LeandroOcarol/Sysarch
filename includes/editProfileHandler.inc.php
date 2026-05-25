<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $last_name = $_POST["lName"];
    $first_name = $_POST["fName"];
    $middle_name = $_POST["middleName"];
    $email = $_POST["email"];
    $course = $_POST["course"];
    $course_level = $_POST["courseLevel"];
    $address = $_POST["address"];
    $password = $_POST["password"];
    $repeat_password = $_POST["repeat_password"];

    try {
        require_once "dbh.inc.php";

        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
            $fileTmp = $_FILES['profile_image']['tmp_name'];
            $fileName = $_FILES['profile_image']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png'];

            if (in_array($fileExt, $allowed)) {
                $newFileName = "IMG_" . $id . "_" . time() . "." . $fileExt;
                $uploadPath = "../images/students/" . $newFileName;

                if (move_uploaded_file($fileTmp, $uploadPath)) {
                    $imgQuery = "UPDATE students SET profile_image = ? WHERE id = ?";
                    $imgStmt = $pdo->prepare($imgQuery);
                    $imgStmt->execute([$newFileName, $id]);
                }
            }
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: ../editProfile.php?error=invalid_email");
            exit();
        }

        $stmt = $pdo->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            header("Location: ../editProfile.php?error=email_exists");
            exit();
        }

        if (!empty($password)) {
            if ($password !== $repeat_password) {
                header("Location: ../editProfile.php?error=password_mismatch");
                exit();
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = "UPDATE students SET last_name = ?, first_name = ?, middle_name = ?, email = ?, course = ?, course_level = ?, address = ?, student_password = ? WHERE id = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$last_name, $first_name, $middle_name, $email, $course, $course_level, $address, $hashedPassword, $id]);
        } else {
            $query = "UPDATE students SET last_name = ?, first_name = ?, middle_name = ?, email = ?, course = ?, course_level = ?, address = ? WHERE id = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$last_name, $first_name, $middle_name, $email, $course, $course_level, $address, $id]);
        }

        if (isset($_SESSION["first_name"])) {
            $_SESSION["first_name"] = $first_name;
            $_SESSION["last_name"] = $last_name;
        }

        header("Location: ../editProfile.php?success=updated");
        exit();
    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }
} else {
    header("Location: ../editProfile.php");
}