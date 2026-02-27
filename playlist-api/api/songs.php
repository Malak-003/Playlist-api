<?php
header('Content-Type: application/json');
require_once("../db.php");

// Return single song if id is provided

if (!empty($_GET['id'])) {

    $sql = "SELECT songs.id, songs.title, songs.album, songs.duration, 
            artists.name AS artist, genres.name AS genre 
            FROM songs 
            INNER JOIN artists ON songs.artist = artists.id
            INNER JOIN genres ON songs.genre = genres.id
            WHERE songs.id = :id";

    $stmt = $dbh->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    $song = $stmt->fetch(PDO::FETCH_ASSOC);

    // If song not found
    if (!$song) {
        http_response_code(404);
        echo json_encode(["error" => "Song not found"]);
        exit();
    }

    echo json_encode($song);
    exit();
}


// Return all songs (no id provided)


$sql = "SELECT songs.id, songs.title, songs.album, songs.duration, 
        artists.name AS artist, genres.name AS genre 
        FROM songs 
        INNER JOIN artists ON songs.artist = artists.id
        INNER JOIN genres ON songs.genre = genres.id";

$results = $dbh->query($sql);
$songs = $results->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($songs);