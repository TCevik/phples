<?php
// Start de sessie
session_start();

// Verbinding maken met de database
$conn = new mysqli("db", "root", "supergeheim", "phples");
if ($conn->connect_error) {
    die("Database verbinding mislukt: " . $conn->connect_error);
}

$error_message = "";

// SLIM TRUCJE: Maak de tabel automatisch aan als deze nog niet bestaat!
$maakTabel = "CREATE TABLE IF NOT EXISTS gebruikers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
)";
$conn->query($maakTabel);


// Check of het formulier is verzonden
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // SQL query om de gebruiker te zoeken
    // LET OP: In een echte app gebruik je dit niet (SQL injection gevaar), 
    // maar voor dit schoolvoorbeeld volgen we de basis stappen.
    $sql = "SELECT * FROM gebruikers WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Inloggen geslaagd!
        $_SESSION['user'] = $username;
        header("Location: ingelogd.php");
        exit();
    } else {
        // Inloggen mislukt
        $error_message = "Onjuiste gebruikersnaam of wachtwoord.";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f4; }
        .login-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        .error { color: red; margin-bottom: 10px; font-size: 0.9em; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Inloggen</h2>
        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Gebruikersnaam" required>
            <input type="password" name="password" placeholder="Wachtwoord" required>
            <button type="submit" name="login">Inloggen</button>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>
