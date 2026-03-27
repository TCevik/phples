<!DOCTYPE html>
<html lang="nl">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gebruikers Systeem</title>
</head>
<body>
    <h2>Nieuwe gebruiker toevoegen</h2>
	<form action='toevoegen.php' method='post'>
		Gebruikersnaam:<br>
		<input type='text' name='gebruikersnaam' required><br><br>
		Wachtwoord:<br>
		<input type='text' name='wachtwoord' required><br><br>
		<input type='submit' name='submit' value='Opslaan'>
	</form>
    <br>
    <a href="users.php">Bekijk de lijst met alle gebruikers</a><br>
    <a href="periode2.php">Periode 2: Loops</a><br>
    <a href="branches.php">Periode 2: Keuzestructuren (Branches)</a>
</body>
</html>