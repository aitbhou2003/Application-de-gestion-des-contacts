<?php
require("database.php");
session_start();
$user = $_POST['username'];
$email = $_POST['email'];
$pass = $_POST['password'];
$_SESSION['error'] = null ;
for ($i = 0; $i < count($users); $i++) {
    if ($users[$i]['username'] == $user || $users[$i]['email'] == $email) {
        $_SESSION['error'] = 'the username or email was already exist';
        header(header: "Location: index.php");
        exit();
    }
}
$_SESSION['error'] = '';
$signe = $pdo->prepare(query: "INSERT INTO users (`username`,`email`,`password`) VALUES (?,?,?)");
$signe->execute([$user, $email, $pass]);
$lastId = $pdo->lastInsertId();
$_SESSION['id'] = $lastId;
header("Location: profile-details.php");




?>