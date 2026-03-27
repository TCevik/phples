<?php
// Start de sessie
session_start();

// Check of de gebruiker is ingelogd
if (!isset($_SESSION['user'])) {
    // Zo niet, stuur terug naar het inlogformulier
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 50px; text-align: center; }
        .welcome-box { background-color: #d4edda; border-color: #c3e6cb; color: #155724; padding: 20px; border-radius: 5px; display: inline-block; }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>Welkom, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
        <p>Je bent succesvol ingelogd met behulp van een sessie variabele.</p>
        <br>
        <a href="form.php?logout=1">Uitloggen</a>
    </div>
</body>
</html>
<?php
// Bonus: Uitloggen logica als je op de link klikt
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: form.php");
    exit();
}
?>
