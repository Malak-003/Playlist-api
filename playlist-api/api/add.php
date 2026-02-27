<?php
header('Content-Type: application/json');
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit();
}

// Check required fields
$required = ['title', 'album', 'duration', 'artist', 'genre'];

foreach ($required as $field) {
    if (empty($_POST[$field])) {
        http_response_code(400);
        echo json_encode(["error" => "$field is required"]);
        exit();
    }
}

$sql = "INSERT INTO songs (title, album, duration, artist, genre) VALUES (:title, :album, :duration, :artist, :genre)";

$stmt = $dbh->prepare($sql);

$stmt->execute([
    ':title' => $_POST['title'],
    ':album' => $_POST['album'],
    ':duration' => $_POST['duration'],
    ':artist' => $_POST['artist'],
    ':genre' => $_POST['genre']
]);

http_response_code(201);
echo json_encode(["message" => "Song added"]);
