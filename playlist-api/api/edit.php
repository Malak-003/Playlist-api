<?php
header('Content-Type: application/json');
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    echo json_encode(["error" => "Method not allowed"]);
    exit();
}

if (empty($_GET['id'])) {
    echo json_encode(["error" => "ID is required"]);
    exit();
}

// Get PUT data
parse_str(file_get_contents("php://input"), $_PUT);

$sql = "UPDATE songs SET title = :title, album = :album, duration = :duration, artist = :artist, genre = :genre WHERE id = :id";

$stmt = $dbh->prepare($sql);

$stmt->execute([
    ':title' => $_PUT['title'],
    ':album' => $_PUT['album'],
    ':duration' => $_PUT['duration'],
    ':artist' => $_PUT['artist'],
    ':genre' => $_PUT['genre'],
    ':id' => $_GET['id']
]);

echo json_encode(["message" => "Song updated"]);