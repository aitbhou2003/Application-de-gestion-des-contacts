<?php
require("database.php");

session_start();

$loginId = $_SESSION['id'];
// echo "{$loginId}"

$selectFronContactsById  =  $pdo->prepare("SELECT * FROM `contacts` WHERE user_id = ?");
$selectFronContactsById->execute([$loginId]);
$contacts = $selectFronContactsById->fetchAll(PDO::FETCH_ASSOC);

$columns = [];
$action = '';
$isEmpty = 'Your contacts is empty pleas add one';

if (!empty($contacts)) {
    $columns = array_keys($contacts[0]);
    $action = 'action';
    $isEmpty = '';

}


?>