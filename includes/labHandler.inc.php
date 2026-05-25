<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once 'dbh.inc.php';

// Allow students to access read-only GET actions; restrict POST to admins
$isAdmin = $_SESSION['role'] === 'admin';
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Students can only access certain read-only GET actions
$studentAllowedGetActions = ['get_available_pcs', 'get_labs'];
if ($method === 'POST' && !$isAdmin) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}
if ($method === 'GET' && !$isAdmin && !in_array($action, $studentAllowedGetActions)) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// Detect schema variations: some DBs use `max_pcs`, older ones use `capacity`
$hasMaxPcs = false;
$hasCapacity = false;
try {
    $hasMaxPcs = $pdo->query("SHOW COLUMNS FROM labs LIKE 'max_pcs'")->rowCount() > 0;
    $hasCapacity = $pdo->query("SHOW COLUMNS FROM labs LIKE 'capacity'")->rowCount() > 0;
} catch (Exception $e) {
    // table might not exist yet; ignore and let individual queries fail with a clear error
}
// Normalized field name to use in code
$pcsField = $hasMaxPcs ? 'max_pcs' : ($hasCapacity ? 'capacity' : 'max_pcs');

// GET actions
if ($method === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'get_labs') {
        $stmt = $pdo->query("SELECT * FROM labs ORDER BY lab_number ASC");
        $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // normalize field name so client always receives `max_pcs`
        foreach ($labs as &$l) {
            if (!isset($l['max_pcs']) && isset($l['capacity'])) {
                $l['max_pcs'] = (int)$l['capacity'];
            } elseif (!isset($l['max_pcs'])) {
                $l['max_pcs'] = 0;
            }
        }
        unset($l);
        echo json_encode(['success' => true, 'labs' => $labs]);
        exit;
    }

    if ($action === 'get_available_pcs' && isset($_GET['lab_number'])) {
        $lab = trim($_GET['lab_number']);
        $stmt = $pdo->prepare("SELECT pc_number FROM lab_pcs WHERE lab_number = ? AND status = 'AVAILABLE' ORDER BY pc_number ASC");
        $stmt->execute([$lab]);
        $pcs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'pcs' => $pcs]);
        exit;
    }

    if ($action === 'get_lab_pcs' && isset($_GET['lab_number'])) {
        $lab = trim($_GET['lab_number']);
        $stmt = $pdo->prepare("SELECT * FROM lab_pcs WHERE lab_number = ? ORDER BY pc_number ASC");
        $stmt->execute([$lab]);
        $pcs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'pcs' => $pcs]);
        exit;
    }
}

// POST actions
if ($method === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'add_lab') {
        $lab_number = trim($_POST['lab_number'] ?? '');
        $max_pcs = intval($_POST['max_pcs'] ?? 0);

        if ($lab_number === '' || $max_pcs <= 0) {
            echo json_encode(['success' => false, 'message' => 'Lab number and max PCs are required']);
            exit;
        }

        try {
            $pdo->beginTransaction();

            // Insert or update labs table using the correct column name for this DB
            if ($hasMaxPcs) {
                $stmt = $pdo->prepare("INSERT INTO labs (lab_number, max_pcs) VALUES (?, ?) ON DUPLICATE KEY UPDATE max_pcs = VALUES(max_pcs)");
                $stmt->execute([$lab_number, $max_pcs]);
            } elseif ($hasCapacity) {
                $stmt = $pdo->prepare("INSERT INTO labs (lab_number, capacity) VALUES (?, ?) ON DUPLICATE KEY UPDATE capacity = VALUES(capacity)");
                $stmt->execute([$lab_number, $max_pcs]);
            } else {
                // Try default column name; this will fail with a clear exception if schema differs
                $stmt = $pdo->prepare("INSERT INTO labs (lab_number, max_pcs) VALUES (?, ?) ON DUPLICATE KEY UPDATE max_pcs = VALUES(max_pcs)");
                $stmt->execute([$lab_number, $max_pcs]);
            }

            // Ensure lab_pcs rows exist up to max_pcs
            for ($i = 1; $i <= $max_pcs; $i++) {
                $pcNum = str_pad($i, 2, '0', STR_PAD_LEFT);
                $stmt = $pdo->prepare("INSERT INTO lab_pcs (lab_number, pc_number, status) VALUES (?, ?, 'AVAILABLE') ON DUPLICATE KEY UPDATE lab_number = lab_number");
                $stmt->execute([$lab_number, $pcNum]);
            }

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Lab added/updated successfully']);
        } catch (PDOException $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Error saving lab: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'update_lab') {
        $old_lab_number = trim($_POST['old_lab_number'] ?? '');
        $lab_number = trim($_POST['lab_number'] ?? '');
        $max_pcs = intval($_POST['max_pcs'] ?? 0);

        if ($old_lab_number === '' || $lab_number === '' || $max_pcs <= 0) {
            echo json_encode(['success' => false, 'message' => 'Lab, original lab, and max PCs are required']);
            exit;
        }

        try {
            $pdo->beginTransaction();

            $checkStmt = $pdo->prepare("SELECT lab_number FROM labs WHERE lab_number = ?");
            $checkStmt->execute([$old_lab_number]);
            if ($checkStmt->rowCount() === 0) {
                echo json_encode(['success' => false, 'message' => 'Original lab not found']);
                exit;
            }

            if ($old_lab_number !== $lab_number) {
                $dupStmt = $pdo->prepare("SELECT lab_number FROM labs WHERE lab_number = ?");
                $dupStmt->execute([$lab_number]);
                if ($dupStmt->rowCount() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Target lab number already exists']);
                    exit;
                }
            }

            if ($hasMaxPcs) {
                $stmt = $pdo->prepare("UPDATE labs SET lab_number = ?, max_pcs = ? WHERE lab_number = ?");
                $stmt->execute([$lab_number, $max_pcs, $old_lab_number]);
            } elseif ($hasCapacity) {
                $stmt = $pdo->prepare("UPDATE labs SET lab_number = ?, capacity = ? WHERE lab_number = ?");
                $stmt->execute([$lab_number, $max_pcs, $old_lab_number]);
            } else {
                $stmt = $pdo->prepare("UPDATE labs SET lab_number = ?, max_pcs = ? WHERE lab_number = ?");
                $stmt->execute([$lab_number, $max_pcs, $old_lab_number]);
            }

            if ($old_lab_number !== $lab_number) {
                $stmt = $pdo->prepare("UPDATE lab_pcs SET lab_number = ? WHERE lab_number = ?");
                $stmt->execute([$lab_number, $old_lab_number]);
            }

            for ($i = 1; $i <= $max_pcs; $i++) {
                $pcNum = str_pad($i, 2, '0', STR_PAD_LEFT);
                $stmt = $pdo->prepare("INSERT INTO lab_pcs (lab_number, pc_number, status) VALUES (?, ?, 'AVAILABLE') ON DUPLICATE KEY UPDATE lab_number = lab_number");
                $stmt->execute([$lab_number, $pcNum]);
            }

            $stmt = $pdo->prepare("DELETE FROM lab_pcs WHERE lab_number = ? AND CAST(pc_number AS UNSIGNED) > ?");
            $stmt->execute([$lab_number, $max_pcs]);

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Lab updated successfully']);
        } catch (PDOException $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Error updating lab: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'update_pc_status') {
        $lab_number = trim($_POST['lab_number'] ?? '');
        $pc_number = trim($_POST['pc_number'] ?? '');
        $status = trim($_POST['status'] ?? '');

        if ($lab_number === '' || $pc_number === '' || $status === '') {
            echo json_encode(['success' => false, 'message' => 'Missing parameters']);
            exit;
        }

        $allowed = ['AVAILABLE', 'MAINTENANCE', 'UNAVAILABLE'];
        if (!in_array(strtoupper($status), $allowed, true)) {
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO lab_pcs (lab_number, pc_number, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = VALUES(status)");
            $stmt->execute([$lab_number, $pc_number, strtoupper($status)]);
            echo json_encode(['success' => true, 'message' => 'PC status updated']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error updating PC status: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'delete_lab') {
        $lab_number = trim($_POST['lab_number'] ?? '');
        if ($lab_number === '') {
            echo json_encode(['success' => false, 'message' => 'Lab number required']);
            exit;
        }
        try {
            $stmt = $pdo->prepare("DELETE FROM lab_pcs WHERE lab_number = ?");
            $stmt->execute([$lab_number]);
            $stmt = $pdo->prepare("DELETE FROM labs WHERE lab_number = ?");
            $stmt->execute([$lab_number]);
            echo json_encode(['success' => true, 'message' => 'Lab deleted']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error deleting lab']);
        }
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
