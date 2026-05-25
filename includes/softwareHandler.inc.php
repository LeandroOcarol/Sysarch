<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    echo json_encode(["success" => false, "message" => "Not authorized"]);
    exit();
}

require_once "dbh.inc.php";

// GET: Fetch software for a lab
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['action'])) {
    
    if ($_GET['action'] === 'get_lab_software' && isset($_GET['lab_number'])) {
        $lab_number = trim($_GET['lab_number']);
        
        $stmt = $pdo->prepare("
            SELECT * FROM software_availability
            WHERE lab_number = ?
            ORDER BY category, software_name
        ");
        $stmt->execute([$lab_number]);
        $software = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "software" => $software]);
        exit();
    }
    
    if ($_GET['action'] === 'get_all_labs_software') {
        $stmt = $pdo->query("
            SELECT DISTINCT lab_number FROM software_availability
            ORDER BY lab_number
        ");
        $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
            // Prefer returning configured labs from `labs` table so admins can
            // add software to labs even when they have no software yet.
            try {
                $stmt = $pdo->query("SELECT lab_number FROM labs ORDER BY lab_number");
                $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                // Fallback to software_availability if no labs configured yet
                if (empty($labs)) {
                    $stmt = $pdo->query("SELECT DISTINCT lab_number FROM software_availability ORDER BY lab_number");
                    $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
                echo json_encode(["success" => true, "labs" => $labs]);
            } catch (PDOException $e) {
                // On error, fallback to previous behavior
                $stmt = $pdo->query("SELECT DISTINCT lab_number FROM software_availability ORDER BY lab_number");
                $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode(["success" => true, "labs" => $labs]);
            }
            exit();
    }
}

// POST: Add software
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
    
    if ($_POST['action'] === 'add_software') {
        $lab_number = trim($_POST['lab_number']);
        $software_name = trim($_POST['software_name']);
        $version = trim($_POST['version'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($lab_number) || empty($software_name)) {
            echo json_encode(["success" => false, "message" => "Lab number and software name required"]);
            exit();
        }
        
        try {
            // Handle "ALL_LABS" option
            if ($lab_number === 'ALL_LABS') {
                // Get all labs
                $labs_stmt = $pdo->query("SELECT lab_number FROM labs ORDER BY lab_number");
                $labs = $labs_stmt->fetchAll(PDO::FETCH_COLUMN);
                
                if (empty($labs)) {
                    echo json_encode(["success" => false, "message" => "No labs found in system"]);
                    exit();
                }
                
                // Insert software for each lab
                $stmt = $pdo->prepare("
                    INSERT INTO software_availability (lab_number, software_name, version, category, description)
                    VALUES (?, ?, ?, ?, ?)
                ");
                
                $added_count = 0;
                $skipped_count = 0;
                
                foreach ($labs as $lab) {
                    try {
                        $stmt->execute([$lab, $software_name, $version, $category, $description]);
                        $added_count++;
                    } catch (PDOException $e) {
                        // Skip if duplicate already exists
                        if (strpos($e->getMessage(), 'Duplicate') !== false) {
                            $skipped_count++;
                        } else {
                            throw $e;
                        }
                    }
                }
                
                $message = "Software added to $added_count labs";
                if ($skipped_count > 0) {
                    $message .= " (" . $skipped_count . " labs already had this software)";
                }
                echo json_encode(["success" => true, "message" => $message]);
            } else {
                // Add to single lab
                $stmt = $pdo->prepare("
                    INSERT INTO software_availability (lab_number, software_name, version, category, description)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$lab_number, $software_name, $version, $category, $description]);
                
                echo json_encode(["success" => true, "message" => "Software added successfully"]);
            }
        } catch (PDOException $e) {
            error_log("Software Handler Error: " . $e->getMessage());
            if (strpos($e->getMessage(), 'Duplicate') !== false) {
                echo json_encode(["success" => false, "message" => "Software already exists for this lab"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error adding software: " . $e->getMessage()]);
            }
        }
        exit();
    }
    
    if ($_POST['action'] === 'delete_software') {
        $software_id = (int)$_POST['software_id'];
        
        $stmt = $pdo->prepare("DELETE FROM software_availability WHERE id = ?");
        $stmt->execute([$software_id]);
        
        echo json_encode(["success" => true, "message" => "Software deleted"]);
        exit();
    }
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
