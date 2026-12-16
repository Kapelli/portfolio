# Kaapo Kivijärvi – Portfolio

Henkilökohtainen portfoliosivusto, jossa esittelen projektejani, osaamistani ja koulutustani.

## Mitä sivusto tekee

- Esittelee kolme projektia kuvakarusellissa (Pimeäverkko, Salibandyn tulospalvelu ja Godot-tasohyppelypeli) teknologioineen ja linkkeineen.
- Listaa osaamisen ryhmiteltynä: ohjelmointi, visuaalinen toteutus, kehitystyökalut ja Office-sovellukset.
- Kertoo koulutustaustan.
- Sisältää yhteydenottolomakkeen, jonka viestit tallentuvat MySQL-tietokantaan.
- Mukautuu tietokoneen, tabletin ja puhelimen näytölle (burger-valikko kapeilla näytöillä).

## Teknologiat

- **PHP** – lomakkeen käsittely, validointi ja tietokantayhteys (mysqli, prepared statements)
- **MySQL** – yhteydenottojen tallennus
- **HTML ja CSS** – rakenne ja tyylit, responsiivinen ulkoasu
- **JavaScript** – projektikaruselli ja mobiilivalikko

## Projektin rakenne

```
config/      Tietokanta-asetukset (config.php ei kuulu GitHubiin)
css/         Tyylitiedosto
database/    Tietokantayhteys (db.php) ja taulun luontilause (portfolio.sql)
components/  Uudelleenkäytettävät osat (navbar.php)
img/         Kuvat ja logot
js/          JavaScript
sivustot/      Sivun pääsivu (index.php)
```

## Asennus paikallisesti

1. Asenna PHP ja MySQL, esimerkiksi XAMPP.
2. Tuo `database/portfolio.sql` phpMyAdminiin.
3. Kopioi `config/config.example.php` nimellä `config/config.php` ja täytä tietokannan tiedot.
4. Avaa `public/index.php` palvelimen kautta, esimerkiksi `http://localhost/.../public/index.php`.

## Huomio

Tämä on opintoihin liittyvä projekti, jonka tein tieto- ja viestintätekniikan opinnoissani (Samiedu).
