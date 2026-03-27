<?php
// 1. Verbinding maken
$conn = new mysqli("db", "root", "supergeheim", "phples");

if ($conn->connect_error) {
    die("Database verbinding mislukt: " . $conn->connect_error);
}

echo "<h2>Alle Gebruikers</h2>";

// 2. SLIM TRUCJE: Maak de tabel automatisch aan als deze nog niet bestaat!
$maakTabel = "CREATE TABLE IF NOT EXISTS gebruikers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
)";
$conn->query($maakTabel);

// 3. Alle gebruikers ophalen
$sql = "SELECT id, username FROM gebruikers";
$result = $conn->query($sql);

// 3. Controleren of er resultaten zijn
if ($result && $result->num_rows > 0) {
    echo "<ul>";
    
    // Loop door elke gebruiker heen
    while ($row = $result->fetch_assoc()) {
        echo "<li>";
        echo $row['username'] . " ";
        // Hier maken we de unieke link naar details.php met de ID
        echo "<a href='details.php?id=" . $row['id'] . "'>[Bekijk details]</a>";
        echo "</li>";
    }
    
    echo "</ul>";
} else {
    echo "Er zijn nog geen gebruikers gevonden. <a href='Index.php'>Voeg er eerst één toe!</a>";
}

echo "<br><a href='Index.php'>Terug naar home (toevoegen)</a>";

// 4. Verbinding sluiten
$conn->close();
?>