<?php
// Check of het formulier is verzonden
if(isset($_POST['submit'])){
	if(!empty($_POST['gebruikersnaam']) && !empty($_POST['wachtwoord'])){
	
        // 1. Verbinding maken met de database
		$conn = new mysqli("db", "root", "supergeheim", "phples");
        
		if ($conn->connect_error) {
			die("Database verbinding mislukt: " . $conn->connect_error);
		}

        // 2. SLIM TRUCJE: Maak de tabel automatisch aan als deze nog niet bestaat!
        // Hierdoor krijg je geen errors als je Docker net nieuw is opgestart.
        $maakTabel = "CREATE TABLE IF NOT EXISTS gebruikers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) NOT NULL,
            password VARCHAR(255) NOT NULL
        )";
        $conn->query($maakTabel);

        // 3. Gegevens ophalen uit het formulier
		$user = $_POST['gebruikersnaam'];
		$pass = $_POST['wachtwoord'];

        // 4. Gebruiker toevoegen aan de database
		$sql = "INSERT INTO gebruikers (username, password) VALUES ('$user', '$pass')";
		
        if($conn->query($sql) === TRUE){
			echo "<h2>Gebruiker succesvol toegevoegd!</h2>";
            echo "<a href='users.php'>Ga naar gebruikerslijst</a> of <a href='Index.php'>Voeg nog iemand toe</a>";
		} else {
			echo "Er ging iets mis met de query: " . $conn->error;
		}

        // 5. Verbinding sluiten
        $conn->close();

	} else {
		echo "Vul aub beide velden in! <a href='Index.php'>Ga terug</a>";
	}
} else {
    // Als je direct naar Form.php gaat zonder formulier, stuur terug naar Index.php
    header("Location: Index.php");
}
?>