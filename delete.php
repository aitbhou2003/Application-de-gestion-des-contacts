<?php
include("database.php");
if (isset($_GET['id'])) {
    header("Location: profile-details.php");
}
$id = $_GET['id'];

$delet = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
$delet->execute([$id]);

