<?php
require('database.php');

session_start();
// var_dump($_POST);

$userLOgin = $_POST['username'];
$passLogin = $_POST['password'];
$_SESSION['errorLogin'] = '';
for ($i = 0; $i < count($users); $i++) {
    if ($users[$i]['username'] == $userLOgin && $users[$i]['password'] == $passLogin) {
        $_SESSION['id'] = $users[$i]['id'];
        header(header: "Location: profile-details.php");
        exit();
    }
}


$_SESSION['errorLogin'] = 'the username or password wrong';
header(header: "Location: index.php");





?>