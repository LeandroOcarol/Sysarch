<?php
/**
 * Database Initialization & Auto-Migration Handler
 * Creates missing tables and adds missing columns to existing tables
 */

function initializeDatabase($pdo) {
    try {
        // Create feedback table if it doesn't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `feedback` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `sit_in_id` int(11) NOT NULL,
                `user_id` int(11) NOT NULL,
                `rating` int(11) NOT NULL,
                `message` text,
                `created_at` datetime DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `sit_in_id` (`sit_in_id`),
                KEY `user_id` (`user_id`),
                FOREIGN KEY (`sit_in_id`) REFERENCES `sit_ins` (`sit_id`) ON DELETE CASCADE,
                FOREIGN KEY (`user_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        // Create software_availability table if it doesn't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `software_availability` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `lab_number` varchar(50) NOT NULL,
                `software_name` varchar(100) NOT NULL,
                `version` varchar(50),
                `category` varchar(50),
                `description` text,
                `created_at` datetime DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                UNIQUE KEY `lab_software` (`lab_number`, `software_name`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        // Create notifications table if it doesn't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `notifications` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `user_id` int(11) NOT NULL,
                `type` varchar(50) NOT NULL,
                `message` text NOT NULL,
                `icon` varchar(50) DEFAULT '📢',
                `is_read` tinyint(1) DEFAULT 0,
                `last_viewed` datetime,
                `created_at` datetime DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `user_id` (`user_id`),
                FOREIGN KEY (`user_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
        // Create labs table to keep lab metadata
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS `labs` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `lab_number` varchar(50) NOT NULL UNIQUE,
                `max_pcs` int(11) NOT NULL DEFAULT 0,
                `created_at` datetime DEFAULT current_timestamp(),
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        // Create lab_pcs table to track individual PC status
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS `lab_pcs` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `lab_number` varchar(50) NOT NULL,
                `pc_number` varchar(10) NOT NULL,
                `status` varchar(20) NOT NULL DEFAULT 'AVAILABLE',
                `created_at` datetime DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                UNIQUE KEY `lab_pc_unique` (`lab_number`, `pc_number`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
        // Add missing columns to students table
        $result = $pdo->query("SHOW COLUMNS FROM students LIKE 'id_number'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE students ADD COLUMN id_number varchar(20) NOT NULL UNIQUE AFTER id");
        }

        $result = $pdo->query("SHOW COLUMNS FROM students LIKE 'remaining_sessions'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE students ADD COLUMN remaining_sessions int(11) DEFAULT 30 AFTER session");
        }

        $result = $pdo->query("SHOW COLUMNS FROM students LIKE 'points'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE students ADD COLUMN points int(11) DEFAULT 0 AFTER remaining_sessions");
        }

        // Add missing columns to sit_ins table
        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'lab_number'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN lab_number varchar(50) NOT NULL DEFAULT '' AFTER lab");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'pc_number'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN pc_number varchar(10) DEFAULT NULL AFTER lab_number");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'reservation_date'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN reservation_date date DEFAULT NULL AFTER pc_number");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'reservation_time'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN reservation_time time DEFAULT NULL AFTER reservation_date");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'notes'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN notes text DEFAULT NULL AFTER reservation_time");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'login_time'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN login_time datetime DEFAULT NULL AFTER time_in");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'logout_time'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN logout_time datetime DEFAULT NULL AFTER time_out");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'reward_points'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN reward_points int(11) DEFAULT 0 AFTER logout_time");
        }

        $result = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'created_at'");
        if ($result->rowCount() === 0) {
            $pdo->exec("ALTER TABLE sit_ins ADD COLUMN created_at datetime DEFAULT CURRENT_TIMESTAMP AFTER logout_time");
        }

        $hasTimeIn = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'time_in'")->rowCount() > 0;
        $hasTimeOut = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'time_out'")->rowCount() > 0;
        $hasLoginTime = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'login_time'")->rowCount() > 0;
        $hasLogoutTime = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'logout_time'")->rowCount() > 0;

        if ($hasTimeIn && $hasLoginTime) {
            $pdo->exec("UPDATE sit_ins SET login_time = time_in WHERE login_time IS NULL AND time_in IS NOT NULL");
        }
        if ($hasTimeOut && $hasLogoutTime) {
            $pdo->exec("UPDATE sit_ins SET logout_time = time_out WHERE logout_time IS NULL AND time_out IS NOT NULL");
        }

        return true;
    } catch (Exception $e) {
        error_log("Database initialization error: " . $e->getMessage());
        return false;
    }
}

// Call initialization when database handler is included
if (isset($pdo)) {
    initializeDatabase($pdo);
}
