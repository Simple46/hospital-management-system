<?php
$host = 'localhost';
$dbName = 'hospital_db';
$user ='root';
$pass = '';

try{
    $pdo =new PDO("mysql:host={$host};dbname={$dbName};charset=utf8",$user,$pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo 'Connection succesful';
}
catch(PDOException $e) {
    die('Database Connection Failed' . $e->getMessage());
}


