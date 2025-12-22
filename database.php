<?php

$dsn = "mysql:host=localhost;dbname=gestion_contacts";
$username = "root";
$password = "";
try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "connected";

    $selectAllFromUsers = $pdo->prepare(" SELECT * FROM `users` ");
    $selectAllFromUsers->execute();
    $users = $selectAllFromUsers->fetchAll(PDO::FETCH_ASSOC);




} catch (PDOException $e) {
    echo "connection feild !" . $e->getMessage();
}
