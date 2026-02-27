<?php
require_once("../db.php");

if (!$_GET["id"]) {
    header("Location: ./");
    exit();
} 

$sql = "SELECT songs.title, songs.album, songs.duration, artists.name AS artist_name, genres.name AS genre_name ";
    $sql .= "FROM songs ";
    $sql .= "INNER JOIN artists ON songs.artist = artists.id ";
    $sql .= "INNER JOIN genres ON songs.genre = genres.id ";
    $sql .= "WHERE songs.id = :id";  


$stmt = $dbh->prepare($sql);
$stmt->bindParam(":id", $_GET["id"], PDO::PARAM_INT);
$stmt->execute();
$song = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$song) {
    header("Location: ./");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $song["title"] ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="song-detail">
    <h1><?= $song["title"] ?></h1>
    <p><strong>Artist:</strong> <?= $song["artist_name"] ?></p>
    <p><strong>Album:</strong> <?= $song["album"] ?></p>
    <p><strong>Duration:</strong> <?= $song["duration"] ?></p>
    <p><strong>Genre:</strong> <?= $song["genre_name"] ?></p>
    
    <br>
    <a href="index.php">← Back</a> | 
    <a href="edit.php?id=<?= $_GET['id'] ?>"></a>
</div>
</body>

</html>

