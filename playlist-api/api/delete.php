<?php
header('Content-Type: application/json');
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit();
} 

if (empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["error" => "ID is required"]);
    exit();
}

$sql = "DELETE FROM songs WHERE id = :id";

$stmt = $dbh->prepare($sql);
$stmt->execute([':id' => $_GET['id']]);

echo json_encode(["message" => "Song deleted"]);