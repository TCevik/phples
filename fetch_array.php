<?php
// 1. Verbinding maken met de phples database
$mysqli = new mysqli("db", "root", "supergeheim", "phples");

// 2. Foutmelding als verbinding mislukt
if ($mysqli->connect_error) {
    die("Verbinding mislukt: " . $mysqli->connect_error);
}

// Maak de tabel automatisch aan als deze nog niet bestaat!
$maakTabel = "CREATE TABLE IF NOT EXISTS gebruikers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
)";
$mysqli->query($maakTabel);

// 3. SELECT query die alle gebruikers ophaalt
$sql = "SELECT * FROM gebruikers";

// 4. Voer de query uit en sla op in $result
$result = $mysqli->query($sql);

// 5. Geef een error weer als de query mislukt
if (!$result) {
    die("Query mislukt: " . $mysqli->error);
}

echo "<h2>Lijst met Array (MYSQLI_BOTH):</h2>";

// 6. Gegevens weergeven met while loop en fetch_array(MYSQLI_BOTH)
while ($row = $result->fetch_array(MYSQLI_BOTH)) {
    echo "ID: " . $row['id'] . " - Gebruiker: " . $row['username'] . "<br>";
}

// 7. Maak $result leeg
$result->free();

// 8. Sluit de database verbinding
$mysqli->close();
?>