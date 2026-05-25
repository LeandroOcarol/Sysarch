<?php
$pdo=new PDO('mysql:host=127.0.0.1;port=3307;dbname=monitoring_system','root','');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
foreach($pdo->query('SHOW COLUMNS FROM labs') as $row){
    echo $row['Field'] . "\t" . $row['Type'] . PHP_EOL;
}
