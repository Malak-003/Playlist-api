<?php

try {
$dbh = new PDO("mysql:host=localhost;dbname=playlist", "root", "root");
} catch (PDOException $e) {
	echo "Error!! " . $e->message;
}

