<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Keuzestructuren (Branches)</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px; background-color: #f0f2f5; color: #333; line-height: 1.6; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        h1 { color: #1a73e8; border-bottom: 2px solid #e8eaed; padding-bottom: 10px; margin-top: 0; }
        h2 { color: #5f6368; font-size: 1.2em; margin-top: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
        input[type="number"], select { width: 100%; padding: 12px; border: 1px solid #dadce0; border-radius: 8px; font-size: 16px; box-sizing: border-box; transition: border-color 0.2s; }
        input[type="number"]:focus, select:focus { border-color: #1a73e8; outline: none; }
        .btn { display: inline-block; background-color: #1a73e8; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.2s; }
        .btn:hover { background-color: #1557b0; }
        .result-box { margin-top: 30px; padding: 20px; border-radius: 8px; background-color: #f8f9fa; border-left: 5px solid #1a73e8; }
        .code-snippet { background: #272822; color: #f8f8f2; padding: 15px; border-radius: 6px; overflow-x: auto; font-family: 'Consolas', 'Monaco', monospace; margin-top: 10px; font-size: 14px; }
        .tag { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; text-transform: uppercase; margin-right: 5px; }
        .tag-if { background: #e1f5fe; color: #01579b; }
        .tag-switch { background: #f3e5f5; color: #4a148c; }
    </style>
</head>
<body>
    <div class="container">
        <h1>PHP Keuzestructuren (Branches)</h1>
        <p>In PHP gebruiken we <strong>branches</strong> (vertakkingen) om beslissingen te nemen in code. Dit doen we met <code>if</code>, <code>else</code>, <code>elseif</code> en <code>switch</code>.</p>

        <form method="post" action="">
            <div class="form-group">
                <label for="leeftijd">Voer je leeftijd in:</label>
                <input type="number" name="leeftijd" id="leeftijd" value="<?php echo isset($_POST['leeftijd']) ? htmlspecialchars($_POST['leeftijd']) : '18'; ?>" required>
            </div>

            <div class="form-group">
                <label for="dag">Kies een dag van de week:</label>
                <select name="dag" id="dag">
                    <?php
                    $dagen = ["maandag", "dinsdag", "woensdag", "donderdag", "vrijdag", "zaterdag", "zondag"];
                    foreach ($dagen as $d) {
                        $selected = (isset($_POST['dag']) && $_POST['dag'] == $d) ? 'selected' : '';
                        echo "<option value='$d' $selected>$d</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="check" class="btn">Controleer Branches</button>
        </form>

        <?php
        if (isset($_POST['check'])) {
            $leeftijd = intval($_POST['leeftijd']);
            $dag = $_POST['dag'];

            echo "<div class='result-box'>";
            
            // IF / ELSEIF / ELSE Branching
            echo "<h2><span class='tag tag-if'>IF / ELSE</span> Resultaat</h2>";
            if ($leeftijd < 12) {
                echo "Je bent een kind.";
            } elseif ($leeftijd < 18) {
                echo "Je bent een tiener.";
            } elseif ($leeftijd < 65) {
                echo "Je bent een volwassene.";
            } else {
                echo "Je bent een senior.";
            }

            echo "<div class='code-snippet'>
if (\$leeftijd < 12) {
    echo \"Kind\";
} elseif (\$leeftijd < 18) {
    echo \"Tiener\";
} else {
    echo \"Volwassene/Senior\";
}</div>";

            // SWITCH Branching
            echo "<h2><span class='tag tag-switch'>SWITCH</span> Resultaat</h2>";
            switch ($dag) {
                case "maandag":
                    echo "Pff, de werkweek begint weer.";
                    break;
                case "vrijdag":
                    echo "Bijna weekend! 🥳";
                    break;
                case "zaterdag":
                case "zondag":
                    echo "Heerlijk, het is weekend.";
                    break;
                default:
                    echo "Een gewone doordeweekse dag.";
            }

            echo "<div class='code-snippet'>
switch (\$dag) {
    case \"vrijdag\":
        echo \"Bijna weekend!\";
        break;
    case \"zaterdag\":
    case \"zondag\":
        echo \"Weekend!\";
        break;
    default:
        echo \"Werkdag\";
}</div>";

            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
