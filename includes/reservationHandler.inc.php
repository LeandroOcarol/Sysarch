<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "Not authenticated"]);
    exit();
}

require_once "dbh.inc.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit();
}

$student_id = $_SESSION["id"];
$purpose = trim($_POST['purpose'] ?? '');
$lab_number = trim($_POST['lab_number'] ?? '');
$pc_number = trim($_POST['pc_number'] ?? '');
$reservation_date = trim($_POST['reservation_date'] ?? '');
$reservation_time = trim($_POST['reservation_time'] ?? '');
$notes = trim($_POST['student_notes'] ?? '');

if (!$purpose || !$lab_number || !$pc_number || !$reservation_date || !$reservation_time) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit();
}

if (!preg_match('/^\d{2}:\d{2}$/', $reservation_time)) {
    echo json_encode(["success" => false, "message" => "Invalid time format"]);
    exit();
}

try {
    $studentStmt = $pdo->prepare("SELECT remaining_sessions, points, id_number FROM students WHERE id = ?");
    $studentStmt->execute([$student_id]);
    $student = $studentStmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        echo json_encode(["success" => false, "message" => "Student not found"]);
        exit();
    }

    if ((int)$student['remaining_sessions'] <= 0) {
        echo json_encode(["success" => false, "message" => "No remaining sessions available"]);
        exit();
    }

    $duplicate = $pdo->prepare("SELECT sit_id FROM sit_ins WHERE student_id = ? AND status = 'PENDING' AND reservation_date = ? AND reservation_time = ?");
    $duplicate->execute([$student_id, $reservation_date, $reservation_time]);
    if ($duplicate->fetch()) {
        echo json_encode(["success" => false, "message" => "You already have a pending reservation for that slot"]);
        exit();
    }

    $hasSitInsIdNumber = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'id_number'")->rowCount() > 0;
    $hasCreatedAt = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'created_at'")->rowCount() > 0;

    $insertColumns = "student_id, purpose, lab, lab_number, pc_number, reservation_date, reservation_time, notes, status";
    $insertValues = "?, ?, ?, ?, ?, ?, ?, ?, 'PENDING'";
    $params = [$student_id, $purpose, $lab_number, $lab_number, $pc_number, $reservation_date, $reservation_time, $notes];

    if ($hasSitInsIdNumber) {
        $insertColumns = "student_id, id_number, purpose, lab, lab_number, pc_number, reservation_date, reservation_time, notes, status";
        $insertValues = "?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING'";
        $params = [$student_id, $student['id_number'] ?? null, $purpose, $lab_number, $lab_number, $pc_number, $reservation_date, $reservation_time, $notes];
    }

    if ($hasCreatedAt) {
        $insertColumns .= ", created_at";
        $insertValues .= ", NOW()";
    }

    $insert = $pdo->prepare("INSERT INTO sit_ins ($insertColumns) VALUES ($insertValues)");
    $insert->execute($params);

    echo json_encode(["success" => true, "message" => "Reservation submitted successfully"]);
} catch (PDOException $e) {
    error_log("Reservation save failed: " . $e->getMessage());
    echo json_encode(["success" => false, "message" => "Unable to save reservation"]);
}
