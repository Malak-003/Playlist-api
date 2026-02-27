<?php
require_once("../db.php");

if (!$_GET["id"]) {
    header("Location: ./");
    exit();
}

if ($_POST) {
    $sql = "UPDATE songs SET title = :title, album = :album, duration = :duration, artist = :artist, genre = :genre WHERE id = :id";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam("title", $_POST["title"]);
    $stmt->bindParam("album", $_POST["album"]);
    $stmt->bindParam("duration", $_POST["duration"]);
    $stmt->bindParam("artist", $_POST["artist"], PDO::PARAM_INT);
    $stmt->bindParam("genre", $_POST["genre"], PDO::PARAM_INT);
    $stmt->bindParam("id", $_GET["id"], PDO::PARAM_INT);
    $stmt->execute();

    header("Location: ./");
    exit();
}

$artists = $dbh->query("SELECT id, name FROM artists");
$genres = $dbh->query("SELECT id, name FROM genres");

$sql = "SELECT songs.title, songs.album, songs.duration, artists.name, artists.id AS artistId, genres.name AS genreName, genres.id AS genreId
        FROM songs
        INNER JOIN artists ON songs.artist = artists.id
        INNER JOIN genres ON songs.genre = genres.id
        WHERE songs.id = :id";
        

$stmt = $dbh->prepare($sql);
$stmt->bindParam("id", $_GET["id"], PDO::PARAM_INT);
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
    <title>Edit song</title>
        <link rel="stylesheet" href="style.css">

</head>
<body>

<h1>Edit song</h1>

<form method="POST">

    <div>
        <label>
            <span>Titel</span>
            <input type="text" name="title" value="<?= $song["title"] ?>">
        </label>
    </div>

    <div>
        <label>
            <span>Artist</span>
            <select name="artist">
                <?php foreach ($artists as $artist) { ?>
                    <option value="<?= $artist['id'] ?>" 
                        <?= $artist['id'] == $song["artistId"] ? "selected" : "" ?>>
                        <?= $artist['name'] ?>
                    </option>
                <?php } ?>
            </select>
        </label>
    </div>

    <div>
        <label>
            <span>Album</span>
            <input type="text" name="album" value="<?= $song["album"] ?>">
        </label>
    </div>

    <div>
        <label>
            <span>Duration</span>
            <input type="text" name="duration" value="<?= $song["duration"] ?>">
        </label>
    </div>

    <div>
        <label>
            <span>Genre</span>
            <select name="genre">
                <?php foreach ($genres as $genre) { ?>
                    <option value="<?= $genre['id'] ?>" 
                        <?= $genre['id'] == $song["genreId"] ? "selected" : "" ?>>
                        <?= $genre['name'] ?>
                    </option>
                <?php } ?>
            </select>
        </label>
    </div>

    <button type="submit">Gem</button>
    <br>
    <a href="index.php">Back</a>

</form>

</body>
</html>