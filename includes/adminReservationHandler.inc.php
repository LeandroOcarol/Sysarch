<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once 'dbh.inc.php';

$action = $_POST['action'] ?? '';

if ($action === 'respond_reservation') {
    $sitId = intval($_POST['sit_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $allowed = ['APPROVED', 'CANCELLED', 'REJECTED'];

    if ($sitId <= 0 || !in_array($status, $allowed, true)) {
        echo json_encode(['success' => false, 'message' => 'Invalid reservation request.']);
        exit;
    }
    try {
        if ($status === 'APPROVED') {
            // When admin approves a reservation, convert it into an active sit-in
            $stmt = $pdo->prepare('UPDATE sit_ins SET status = ?, time_in = NOW() WHERE sit_id = ?');
            $stmt->execute(['ACTIVE', $sitId]);
            echo json_encode(['success' => true, 'message' => 'Reservation approved and marked active.']);
            exit;
        } else {
            $stmt = $pdo->prepare('UPDATE sit_ins SET status = ? WHERE sit_id = ?');
            $stmt->execute([$status, $sitId]);
            echo json_encode(['success' => true, 'message' => 'Reservation marked as ' . strtolower($status) . '.']);
            exit;
        }
    } catch (PDOException $e) {
        error_log('Admin respond_reservation failed: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Unable to update reservation.']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Unknown action.']);
