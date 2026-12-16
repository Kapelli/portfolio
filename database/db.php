<?php

// Haetaan tietokannan asetukset config.php-tiedostosta.
$config = require __DIR__ . '/../config/config.php';

// Luodaan yhteys MySQL-tietokantaan.
$conn = new mysqli(
  $config["db_host"],
  $config["db_user"],
  $config["db_password"],
  $config["db_name"]
);

// Keskeytetään suoritus, jos tietokantayhteyttä ei voitu muodostaa.
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Ääkköset toimimaan oikein.
$conn->set_charset("utf8mb4");
?>
