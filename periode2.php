<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Periode 2 - Loops</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .error { color: red; }
        .result { margin-top: 20px; padding: 10px; border: 1px solid #ccc; background-color: #f9f9f9; width: fit-content; }
        form { display: grid; grid-template-columns: 50px 200px; gap: 10px; align-items: center; }
        label { text-align: right; }
        .submit-btn { grid-column: 2; width: 80px; }
    </style>
</head>
<body>
    <h1>Opdracht</h1>
    
    <form method="post" action="">
        <label for="van">Van:</label>
        <input type="number" name="van" id="van" value="<?php echo isset($_POST['van']) ? htmlspecialchars($_POST['van']) : ''; ?>">
        
        <label for="tot">Tot:</label>
        <input type="number" name="tot" id="tot" value="<?php echo isset($_POST['tot']) ? htmlspecialchars($_POST['tot']) : ''; ?>">
        
        <label for="hoe">Hoe:</label>
        <select name="hoe" id="hoe">
            <option value="while" <?php echo (isset($_POST['hoe']) && $_POST['hoe'] == 'while') ? 'selected' : ''; ?>>while</option>
            <option value="do-while" <?php echo (isset($_POST['hoe']) && $_POST['hoe'] == 'do-while') ? 'selected' : ''; ?>>do-while</option>
            <option value="for" <?php echo (isset($_POST['hoe']) && $_POST['hoe'] == 'for') ? 'selected' : ''; ?>>for</option>
        </select>
        
        <input type="submit" name="submit" value="Laat zien" class="submit-btn">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $van = $_POST['van'];
        $tot = $_POST['tot'];
        $hoe = $_POST['hoe'];

        // Check of velden leeg zijn (zonder required attribute)
        if ($van === '' || $tot === '') {
            echo "<p class='error'>Beide velden zijn verplicht!</p>";
        } else {
            $van = intval($van);
            $tot = intval($tot);

            echo "<div class='result'>";
            echo "Gekozen loop: <strong>$hoe</strong><br><br>";

            if ($van <= $tot) {
                switch ($hoe) {
                    case 'while':
                        $i = $van;
                        while ($i <= $tot) {
                            echo $i . " ";
                            $i++;
                        }
                        break;
                    case 'do-while':
                        $i = $van;
                        do {
                            echo $i . " ";
                            $i++;
                        } while ($i <= $tot);
                        break;
                    case 'for':
                        for ($i = $van; $i <= $tot; $i++) {
                            echo $i . " ";
                        }
                        break;
                }
            } else {
                echo "Van moet kleiner of gelijk zijn aan Tot.";
            }
            echo "</div>";
        }
    }
    ?>
</body>
</html>
