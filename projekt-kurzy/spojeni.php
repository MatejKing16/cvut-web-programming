<?php
// Připojení: server, uživatel, heslo, databáze.
$spojeni = mysqli_connect("localhost", "root", "", "projekt_kurzy");
mysqli_set_charset($spojeni, "utf8mb4"); // České znaky.