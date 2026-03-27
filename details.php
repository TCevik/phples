<?php
// 1. Check of er een 'id' in de URL staat (bijv: details.php?id=3)
if (isset($_GET['id'])) {
    
    // Haal het ID uit de URL en zorg dat het een veilig getal (integer) is
    $id = intval($_GET['id']); 

    // 2. Verbinding maken
    $conn = new mysqli("db", "root", "supergeheim", "phples");

    if ($conn->connect_error) {
        die("Database verbinding mislukt: " . $conn->connect_error);
    }

    // 3. Zoek de specifieke gebruiker op basis van het ID
    $sql = "SELECT username, password FROM gebruikers WHERE id = $id";
    $result = $conn->query($sql);

    // 4. Toon de gegevens als de gebruiker is gevonden
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        echo "<h2>Details van deze user</h2>";
        echo "<p><strong>Username:</strong> " . $user['username'] . "</p>";
        echo "<p><strong>Password:</strong> " . $user['password'] . "</p>";
    } else {
        echo "<h2>Fout!</h2>";
        echo "Gebruiker met ID $id bestaat niet.";
    }

    // 5. Verbinding sluiten
    $conn->close();

} else {
    echo "Er is geen gebruiker geselecteerd. (Geen ID in de URL)";
}

// Terugknop
echo "<br><br><a href='users.php'>Terug naar de gebruikerslijst</a>";
?>