<?php
session_start();
require("database.php");



if (isset($_POST['ajouter'])) {
    header("Location: profile-details.php");
}

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$phon = $_POST['phon'];
$adress = $_POST['adress'];
$user_id = $_SESSION['id'];




$ajoute = $pdo->prepare("INSERT INTO contacts (`first_name`,`last_name`,`email`,`adress`,`phon`,user_id) VALUES (?,?,?,?,?,?)");
$ajoute->execute([$firstName,$lastName,$email,$adress,$phon,$user_id]);



