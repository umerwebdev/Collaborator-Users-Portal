<?php

$dsc='mysql:host=localhost;dbname=user_portal_management';
$dbusername='root';
$dbpassword='';
try {
    $pdo = new PDO($dsc , $dbusername ,$dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {

    echo 'connection failed '.$e->getMessage();
} 
