<?php

// Haetaan tietokannan asetukset config.php-tiedostosta.
$config = require __DIR__ . '/../config/config.php';

try {
  // Luodaan yhteys MySQL-tietokantaan.
  $conn = new mysqli(
    $config["db_host"],
    $config["db_user"],
    $config["db_password"],
    $config["db_name"]
  );

  // Ääkköset toimimaan oikein.
  $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
  // Tarkka virhe palvelimen lokiin, käyttäjälle vain yleinen viesti.
  error_log("Tietokantayhteys epäonnistui: " . $e->getMessage());
  http_response_code(500);
  die("Palvelu ei ole tilapäisesti käytettävissä. Yritä myöhemmin uudelleen.");
}

// Vanhemmilla PHP-versioilla virhe ei aiheuta poikkeusta.
if ($conn->connect_error) {
  error_log("Tietokantayhteys epäonnistui: " . $conn->connect_error);
  http_response_code(500);
  die("Palvelu ei ole tilapäisesti käytettävissä. Yritä myöhemmin uudelleen.");
}
?>
