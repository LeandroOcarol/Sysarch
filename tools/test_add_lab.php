<?php
try {
    $pdo=new PDO('mysql:host=127.0.0.1;port=3307;dbname=monitoring_system','root','');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $lab='Lab A';
    $max_pcs=10;
    $hasMax = $pdo->query("SHOW COLUMNS FROM labs LIKE 'max_pcs'")->rowCount()>0;
    $hasCap = $pdo->query("SHOW COLUMNS FROM labs LIKE 'capacity'")->rowCount()>0;
    if ($hasMax) {
        $stmt=$pdo->prepare("INSERT INTO labs (lab_number, max_pcs) VALUES (?, ?) ON DUPLICATE KEY UPDATE max_pcs = VALUES(max_pcs)");
        $stmt->execute([$lab,$max_pcs]);
        echo "Inserted into max_pcs\n";
    } elseif ($hasCap) {
        $stmt=$pdo->prepare("INSERT INTO labs (lab_number, capacity) VALUES (?, ?) ON DUPLICATE KEY UPDATE capacity = VALUES(capacity)");
        $stmt->execute([$lab,$max_pcs]);
        echo "Inserted into capacity\n";
    } else {
        echo "No known column found\n";
    }
} catch (Exception $e) {
    echo 'Error: '.$e->getMessage();
}
