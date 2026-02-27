<?php
require_once("../db.php");

if (!$_GET["id"]) {
    header("Location: ./");
    exit();
} 

$sql = "DELETE FROM songs WHERE id = :id";
$stmt = $dbh->prepare($sql);
$stmt->bindParam(":id", $_GET["id"], PDO::PARAM_INT);
$stmt->execute();

header("Location: ./");
exit();
?>