<?php
require "spojeni.php";
$jmeno = $_POST["jmeno"];


setcookie("jmeno", $jmeno, time()+3600);

$kurzy = mysqli_query($spojeni, "SELECT id, nazev FROM kurzy");
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Výběr kurzu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>2. Výběr kurzu</h1>
    <form action="potvrzeni.php" method="post">
        <input type="hidden" name="jmeno", value="<?= htmlspecialchars($jmeno, ENT_QUOTES, 'UTF-8') ?>">
        <label>Kurz:
            <select name="kurz_id">

                <?php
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