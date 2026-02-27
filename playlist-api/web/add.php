<?php
	require_once("../db.php");

	$artists = $dbh->query("SELECT artists.name AS artist_name, id FROM artists");
    $genres = $dbh->query("SELECT genres.name AS genre_name, id FROM genres");


    if ($_POST) {
    $sql = "INSERT INTO songs (title, album, artist, duration, genre) VALUES (:title, :album, :artist, :duration, :genre)";
 		$stmt = $dbh->prepare($sql);
		$stmt->bindParam("title", $_POST["title"]);
		$stmt->bindParam("album", $_POST["album"]);
		$stmt->bindParam("artist", $_POST["artist"], PDO::PARAM_INT);
		$stmt->bindParam("duration", $_POST["duration"]);
		$stmt->bindParam("genre", $_POST["genre"], PDO::PARAM_INT);

		$stmt->execute();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a song</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1>Add a song</h1>
    <form method="POST">
        <div>
            <label>
                <span>Title</span>
                <input type="text" name="title">
            </label>
        </div>
        <div>
            <label>
                <span>Artist</span>
                <select name="artist">
                    <?php foreach($artists as $artist){ ?>
                        <option value="<?= $artist['id']?>"><?= $artist['artist_name'] ?> </option>

                       <?php } ?>
                </select>
            </label>
        </div>
        <div>
            <label>
                <span>Album</span>
                <input type="text" name="album">
            </label>
        </div>
        <div>
            <label>
                <span>Duration</span>
                <input type="text" name="duration">
            </label>
        </div>
        <div>
            <span>Genre</span>
            <label>
                <select name="genre" >
                    <?php foreach($genres as $genre){ ?>
                        <option value="<?= $genre['id']?>"><?= $genre['genre_name'] ?></option>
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