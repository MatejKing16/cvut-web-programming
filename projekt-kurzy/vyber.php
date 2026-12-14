<?php
require "spojeni.php"; // Načteme připojení k databázi.
$jmeno = $_POST["jmeno"]; // Jméno z prvního formuláře.

// Zapamatujeme jméno v prohlížeči na hodinu. Musí být před HTML.
setcookie("jmeno", $jmeno, time() + 3600);

// Načteme nabídku kurzů z databáze.
$kurzy = mysqli_query($spojeni, "SELECT id, nazev FROM kurzy");
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Výběr kurzu</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <h1>2. Vyber kurz</h1>
    <form action="potvrzeni.php" method="post">
        <!-- Skryté pole předá jméno dál. htmlspecialchars chrání HTML zápis. -->
        <input type="hidden" name="jmeno" value="<?php echo htmlspecialchars($jmeno, ENT_QUOTES, 'UTF-8'); ?>">
        <label>Kurz:
            <select name="kurz_id">
                <?php
                // Každý řádek databáze vytvoří jednu možnost výběru.
                while ($kurz = mysqli_fetch_assoc($kurzy)) {
                    echo '<option value="' . $kurz["id"] . '">';
                    echo htmlspecialchars($kurz["nazev"], ENT_QUOTES, "UTF-8");
                    echo '</option>';
                }
                ?>
            </select>
        </label>
        <button>Pokračovat</button>
    </form>
</body>
</html>