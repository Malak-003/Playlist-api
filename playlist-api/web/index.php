<?php 
require_once("../db.php");

$sql = "SELECT songs.id, songs.title, songs.album, songs.duration, artists.name AS artist_name, genres.name AS genre_name FROM songs 
        INNER JOIN artists ON songs.artist = artists.id
        INNER JOIN genres ON songs.genre = genres.id";

$results = $dbh->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playlist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Songs</h1>

<a href="add.php" class="nav-link">+ Add New Song</a>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Artist</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($results as $row) { ?>
            <tr>
                <td><a href="./songs.php?id=<?= $row["id"] ?>"><?= $row["title"] ?></a></td>
                <td><?= $row["artist_name"] ?></td>
                <td>
                    <a href="./edit.php?id=<?= $row["id"] ?>">Edit</a> | 
                    <a href="./delete.php?id=<?= $row["id"] ?>" class="delete-btn" onclick="return confirm('Delete this song?')">x</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>