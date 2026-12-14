<?php
require "spojeni.php";

// Ukládáme pouze tehdy, když přišel odeslaný formulář.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $jmeno = $_POST["jmeno"];
    $kurz_id = (int) $_POST["kurz_id"];

    // Otazníky jsou místa pro hodnoty. s = text, i = celé číslo.
    $dotaz = mysqli_prepare($spojeni, "INSERT INTO prihlasky (jmeno, kurz_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($dotaz, "si", $jmeno, $kurz_id);
    mysqli_stmt_execute($dotaz); // Vloží nový řádek.

    // Otevřeme přehled bez odeslaného formuláře, aby F5 znovu neukládalo.
    header("Location: prehled.php", true, 303);
    exit;
}

// JOIN připojí ke každé přihlášce název jejího kurzu.
$prihlasky = mysqli_query($spojeni, "
    SELECT prihlasky.jmeno, kurzy.nazev
    FROM prihlasky
    JOIN kurzy ON prihlasky.kurz_id = kurzy.id
");
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Přihlášky</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Přihlášky</h1>
    <!-- Cookie přichází z prohlížeče. ?? použije náhradu, když chybí. -->
    <p>Zapamatované jméno: <?php echo htmlspecialchars($_COOKIE["jmeno"] ?? "Zatím žádné", ENT_QUOTES, "UTF-8"); ?></p>
    <table>
        <tr><th>Jméno</th><th>Kurz</th></tr>
        <?php
        // Každý řádek výsledku vypíšeme jako řádek tabulky.
        while ($radek = mysqli_fetch_assoc($prihlasky)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($radek["jmeno"], ENT_QUOTES, "UTF-8") . "</td>";
            echo "<td>" . htmlspecialchars($radek["nazev"], ENT_QUOTES, "UTF-8") . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <p><a href="index.html">Nová přihláška</a></p>
</body>
</html>