<?php
require "spojeni.php";
$jmeno = $_POST["jmeno"];
$kurz_id = (int) $_POST["kurz_id"]; // (int) zaručí celé číslo.

// WHERE vybere jeden kurz podle ID. Do dotazu vkládáme jen celé číslo.
$vysledek = mysqli_query($spojeni, "SELECT nazev FROM kurzy WHERE id = $kurz_id");
$kurz = mysqli_fetch_assoc($vysledek); // Přečteme vybraný řádek.
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Potvrzení</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>3. Potvrď přihlášku</h1>
    <p>Jméno: <?php echo htmlspecialchars($jmeno, ENT_QUOTES, "UTF-8"); ?></p>
    <p>Kurz: <?php echo htmlspecialchars($kurz["nazev"], ENT_QUOTES, "UTF-8"); ?></p>

    <!-- Třetí formulář předá oba údaje k uložení. -->
    <form action="prehled.php" method="post">
        <input type="hidden" name="jmeno" value="<?php echo htmlspecialchars($jmeno, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="kurz_id" value="<?php echo $kurz_id; ?>">
        <button>Uložit přihlášku</button>
    </form>
</body>
</html>