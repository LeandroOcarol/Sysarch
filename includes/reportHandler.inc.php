<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    echo json_encode(["success" => false, "message" => "Not authorized"]);
    exit();
}

require_once "dbh.inc.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
    
    // Generate report
    if ($_POST['action'] === 'generate_report') {
        $from_date = isset($_POST['from_date']) ? trim($_POST['from_date']) : null;
        $to_date = isset($_POST['to_date']) ? trim($_POST['to_date']) : null;
        $purpose = isset($_POST['purpose']) ? trim($_POST['purpose']) : null;
        $lab_number = isset($_POST['lab_number']) ? trim($_POST['lab_number']) : null;
        $status = isset($_POST['status']) ? trim($_POST['status']) : null;
        
        $query = "
            SELECT 
                s.id,
                s.id_number,
                CONCAT(s.first_name, ' ', s.last_name) as name,
                s.course,
                s.course_level as year,
                si.purpose,
                si.lab_number,
                DATE(si.login_time) as date,
                TIME_FORMAT(si.login_time, '%H:%i') as time_in,
                TIME_FORMAT(si.logout_time, '%H:%i') as time_out,
                CONCAT(
                    FLOOR(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time) / 60),
                    'h ',
                    MOD(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time), 60),
                    'm'
                ) as duration,
                si.reward_points as points,
                si.status
            FROM sit_ins si
            JOIN students s ON si.student_id = s.id
            WHERE 1=1
        ";
        
        $params = [];
        
        if ($from_date) {
            $query .= " AND DATE(si.login_time) >= ?";
            $params[] = $from_date;
        }
        
        if ($to_date) {
            $query .= " AND DATE(si.login_time) <= ?";
            $params[] = $to_date;
        }
        
        if ($purpose) {
            $query .= " AND si.purpose LIKE ?";
            $params[] = "%$purpose%";
        }
        
        if ($lab_number) {
            $query .= " AND si.lab_number = ?";
            $params[] = $lab_number;
        }
        
        if ($status) {
            $query .= " AND si.status = ?";
            $params[] = $status;
        }
        
        $query .= " ORDER BY si.login_time DESC";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $report_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "data" => $report_data]);
        exit();
    }
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
