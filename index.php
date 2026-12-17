<?php

// Sessiota käytetään onnistumisviestin siirtämiseen uudelleenohjauksen yli
session_start();

// Yhdistetään tietokantaan
include __DIR__ . '/database/db.php';

// Alustetaan virheilmoitukset ja onnistumisviesti
$nimiErr = "";
$emailErr = "";
$viestiErr = "";
$onnistui = $_SESSION["onnistui"] ?? "";
unset($_SESSION["onnistui"]);

$nimi = "";
$email = "";
$viesti = "";

// Osoite, johon palataan lomakkeen lähetyksen jälkeen
$takaisin = strtok($_SERVER["REQUEST_URI"], "?") . "#yhteydenotto";

// Tarkistetaan, onko lomake lähetetty
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Honeypot: ihmiset eivät näe tätä kenttää, mutta botit täyttävät sen.
    // Botille näytetään onnistumisviesti, mutta mitään ei tallenneta.
    if (!empty($_POST["nettisivu"])) {
        $_SESSION["onnistui"] = "Viesti lähetetty onnistuneesti!";
        header("Location: " . $takaisin);
        exit;
    }

    // Haetaan lomakkeen tiedot
    $nimi = trim($_POST["nimi"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $viesti = trim($_POST["viesti"] ?? "");

    // Tarkistetaan nimi
    if (empty($nimi)) {
        $nimiErr = "* Nimi on pakollinen";
    } elseif (mb_strlen($nimi) > 100) {
        $nimiErr = "* Nimi on liian pitkä";
    }

    // Tarkistetaan sähköposti
    if (empty($email)) {
        $emailErr = "* Sähköposti on pakollinen";
    } elseif (mb_strlen($email) > 255) {
        $emailErr = "* Sähköposti on liian pitkä";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "* Virheellinen sähköposti";
    }

    // Tarkistetaan viesti
    if (empty($viesti)) {
        $viestiErr = "* Viesti on pakollinen";
    } elseif (mb_strlen($viesti) > 5000) {
        $viestiErr = "* Viesti on liian pitkä";
    }

    // Estetään viestien tulviminen: yksi viesti per 30 sekuntia samalta selaimelta
    if (
        empty($nimiErr) && empty($emailErr) && empty($viestiErr) &&
        isset($_SESSION["viimeksi_lahetetty"]) &&
        time() - $_SESSION["viimeksi_lahetetty"] < 30
    ) {
        $viestiErr = "* Odota hetki ennen uuden viestin lähettämistä";
    }

    // Jos virheitä ei ole, tallennetaan tiedot
    if (
        empty($nimiErr) &&
        empty($emailErr) &&
        empty($viestiErr)
    ) {

        try {
            // Valmistellaan SQL-kysely
            $sql = "INSERT INTO yhteydenotot (nimi, email, viesti)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            // Sidotaan käyttäjän tiedot kyselyyn
            $stmt->bind_param("sss", $nimi, $email, $viesti);

            // Suoritetaan kysely
            $tallennettu = $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            // Virhe kirjataan palvelimen lokiin, käyttäjälle näytetään yleinen viesti
            error_log("Yhteydenoton tallennus epäonnistui: " . $e->getMessage());
            $tallennettu = false;
        }

        if ($tallennettu) {
            $_SESSION["viimeksi_lahetetty"] = time();

            // Tallennetaan viesti sessioon ja ohjataan sivu uudelleen GET-pyynnöksi,
            // jotta päivitys ei lähetä lomaketta uudelleen
            $_SESSION["onnistui"] = "Viesti lähetetty onnistuneesti!";
            header("Location: " . $takaisin);
            exit;
        } else {
            $viestiErr = "* Viestin lähettäminen epäonnistui.";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaapo Kivijärvi | Portfolio</title>
<<<<<<< HEAD
    <meta name="description"
        content="Kaapo Kivijärven portfolio: verkkosivuprojekteja, osaaminen ja koulutus. Tieto- ja viestintätekniikan opiskelija Savonlinnasta.">
=======
    <meta name="description" content="Kaapo Kivijärven portfolio: verkkosivuprojekteja, osaaminen ja koulutus. Tieto- ja viestintätekniikan opiskelija Savonlinnasta.">
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <!-- Ilman JavaScriptiä näytetään kaikki projektit allekkain -->
    <noscript>
        <style>
            .mySlides {
                display: block;
            }

            .prev,
            .next {
                display: none;
            }
        </style>
    </noscript>
</head>

<body>
    <main>
        <?php include __DIR__ . '/components/navbar.php'; ?>

        <header id="top">
            <div class="HeaderNimiKeskitys">
                <h1 class="HeaderNimi">

                    <span class="tekstin-korostus">
                        Kaapo
                    </span>
                    Kivijärvi
                </h1>
            </div>
            <div class="HeaderTeksti">
                <p class="TietoaTeksti">
                    Hei! Olen Kaapo Kivijärvi. Olen 18-vuotias tieto- ja viestintätekniikan opiskelija Savonlinnasta.
<<<<<<< HEAD
                    Toteutan verkkosivuja sekä frontend- että backend-puolella. Frontend-kehityksessä käytän HTML-, CSS-
                    ja
=======
                    Toteutan verkkosivuja sekä frontend- että backend-puolella. Frontend-kehityksessä käytän HTML-, CSS- ja
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                    JavaScript-teknologioita, kun taas backend-puolella hyödynnän PHP:tä ja MySQL-tietokantoja. Olen
                    myös
                    perehtynyt toteuttamaan pieniä projekteja käyttäen Python-koodikieltä.
                </p>
                <span class="Napit-sivustolle-keskitys">
                    <span class="Napit-sivustolle">
                        <a href="#projektit">Projektit</a>
                    </span>
                    <span class="Napit-sivustolle">
                        <a href="#yhteydenotto">Ota yhteyttä</a>
                    </span>
                </span>
            </div>
        </header>
        <section>
            <article id="projektit">
                <span class="projektit">
                    <h2 class="osio-otsikko">Projektit</h2>
                    <p>
                        Alla näet minun luomia projekteja.
                    </p>

                </span>


                <!-- Pimeäverkko -->


                <!-- Slideshow container -->
                <div class="slideshow-container">

                    <!-- Full-width images with number and caption text -->
                    <div class="mySlides fade">
                        <div class="numbertext">
                            1 / 3
                        </div>
                        <div class="slideshow-sisalto">

                            <div class="seuraavanappi">
<<<<<<< HEAD
                                <button type="button" class="prev" onclick="plusSlides(-1)"
                                    aria-label="Edellinen projekti">
=======
                                <button type="button" class="prev" onclick="plusSlides(-1)" aria-label="Edellinen projekti">
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                                    <span class="nuoli-animaatio-vasen">&#10094;</span>
                                </button>

                                <img src="img/pimeaverkko.png" alt="Pimeäverkko">
                                <!-- Next and previous buttons -->

<<<<<<< HEAD
                                <button type="button" class="next" onclick="plusSlides(1)"
                                    aria-label="Seuraava projekti">
=======
                                <button type="button" class="next" onclick="plusSlides(1)" aria-label="Seuraava projekti">
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                                    <span class="nuoli-animaatio-oikea">&#10095;</span>
                                </button>
                            </div>
                        </div>
                        <div class="Projekti-teksti">
                            <h3>Pimeäverkko</h3>
                            <div class="projekti-sisalto">
                                <p>
                                    Pimeäverkko on keskustelusovellus, jossa käyttäjät voivat luoda julkaisuja,
                                    osallistua keskusteluihin sekä luoda ja hallita omia ryhmiään.
                                    Sovelluksen tarkoituksena on tarjota käyttäjille yhteisöllinen ympäristö,
                                    jossa he voivat jakaa ajatuksiaan, keskustella eri aiheista ja olla
                                    vuorovaikutuksessa muiden käyttäjien kanssa.

                                    <br><br>

                                    Projekti on toteutettu käyttäen HTML-, CSS- ja JavaScript-tekniikoita
                                    käyttöliittymän rakentamiseen sekä PHP:tä ja MySQL-tietokantaa
                                    palvelinpuolen toiminnallisuuksiin ja tietojen tallentamiseen.

                                    <br><br>

                                    Projektin aikana kehityin tyylittelyssä ja tietokannan toteuttamisessa.
                                </p>
                                <div class="teknologiat-linkki">
                                    <div class="Teknologia">
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/html.png" alt="">
                                            <p>HTML</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/css.png" alt="">
                                            <p>CSS</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="img/js.png" alt="">
                                            <p>JavaScript</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="img/programing.png" alt="">
                                            <p>PHP</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/mysql.png" alt="">
                                            <p>MySQL</p>
                                        </span>
                                    </div>
                                    <span class="linkkiSivustolleKeskitys">
                                        <span class="linkkiSivustolleSivusto">
                                            <a href="https://pimea-verkko.freepage.cc/">Sivustolle</a>
                                        </span>
                                        <span class="linkkiSivustolle">
                                            <img src="img/github.png" alt="">
                                            <a href="https://github.com/Kapelli/pime-verkko/">GitHub</a>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Salibandyn -tulospalvelu -->


                    <div class="mySlides fade">
                        <div class="numbertext">
                            2 / 3
                        </div>
                        <div class="slideshow-sisalto">

                            <div class="seuraavanappi">
<<<<<<< HEAD
                                <button type="button" class="prev" onclick="plusSlides(-1)"
                                    aria-label="Edellinen projekti">
=======
                                <button type="button" class="prev" onclick="plusSlides(-1)" aria-label="Edellinen projekti">
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                                    <span class="nuoli-animaatio-vasen">&#10094;</span>
                                </button>

                                <img src="img/sahlyn.png" alt="Salibandyn tulospalvelu">
                                <!-- Next and previous buttons -->

<<<<<<< HEAD
                                <button type="button" class="next" onclick="plusSlides(1)"
                                    aria-label="Seuraava projekti">
=======
                                <button type="button" class="next" onclick="plusSlides(1)" aria-label="Seuraava projekti">
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                                    <span class="nuoli-animaatio-oikea">&#10095;</span>
                                </button>
                            </div>
                        </div>
                        <div class="Projekti-teksti">
                            <h3>Salibandyn tulospalvelu</h3>
                            <div class="projekti-sisalto">
                                <p>
                                    Salibandyn tulospalvelu on sivusto, jonka avulla ylläpidetään ja
                                    tilastoidaan pelejä. Käyttäjä pääsee näkemään pelattujen pelien tilastoja.
                                    Ylläpitäjä lisää pelin maalit sivustolla ja pelin päätyttyä peli
                                    tilastoidaan automaattisesti.
                                    <br><br>

                                    Projekti on toteutettu käyttäen HTML-, CSS- ja JavaScript-tekniikoita
                                    käyttöliittymän rakentamiseen sekä PHP:tä ja MySQL-tietokantaa
                                    palvelinpuolen toiminnallisuuksiin ja tietojen tallentamiseen.

                                    <br><br>

                                    Sivusto on tiimiprojekti. Olin projektin projektipäällikkö, sen lisäksi osuuteni oli
                                    toteuttaa Pelitila-toiminnallisuus ja
                                    tyylittely.

                                    <br><br>

                                    Projekti laajensi ymmärrystäni backendistä ja kuinka tietokanta toimii.
                                </p>
                                <div class="teknologiat-linkki">
                                    <div class="Teknologia">
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/html.png" alt="">
                                            <p>HTML</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/css.png" alt="">
                                            <p>CSS</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="img/js.png" alt="">
                                            <p>JavaScript</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="img/programing.png" alt="">
                                            <p>PHP</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/mysql.png" alt="">
                                            <p>MySQL</p>
                                        </span>
                                    </div>
<<<<<<< HEAD
                                    <span class="linkkiSivustolleKeskitys">
                                        <span class="linkkiSivustolleSivusto">
                                            <a href="https://sahlytulos.infinityfree.io">Sivustolle</a>
                                        </span>
                                        <span class="linkkiSivustolle">
                                            <img src="img/github.png" alt="">
                                            <a href="https://github.com/Kapelli/Sahlyn-tulospalvelu">GitHub</a>
                                        </span>
                                    </span>
=======
                                    <!-- <span class="linkkiSivustolleKeskitys">
                                        <span class="linkkiSivustolleSivusto">
                                            <a href="https://pimea-verkko.freepage.cc/">Sivustolle</a>
                                        </span>
                                        <span class="linkkiSivustolle">
                                            <img src="img/github.png" alt="">
                                            <a href="https://github.com/Kapelli/pime-verkko/">GitHub</a>
                                        </span>
                                    </span> -->
                                    <p class="työnalla">Sivusto on työn alla.
                                        <br>
                                        Ei ole julkista GitHubia vielä.
                                    </p>
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Godot tasohyppelypeli -->


                    <div class="mySlides fade">
                        <div class="numbertext">
                            3 / 3
                        </div>
                        <div class="slideshow-sisalto">

                            <div class="seuraavanappi">
<<<<<<< HEAD
                                <button type="button" class="prev" onclick="plusSlides(-1)"
                                    aria-label="Edellinen projekti">
=======
                                <button type="button" class="prev" onclick="plusSlides(-1)" aria-label="Edellinen projekti">
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                                    <span class="nuoli-animaatio-vasen">&#10094;</span>
                                </button>

                                <img src="img/tasohyppelypeli.png" alt="Tasohyppelypeli">
                                <!-- Next and previous buttons -->

<<<<<<< HEAD
                                <button type="button" class="next" onclick="plusSlides(1)"
                                    aria-label="Seuraava projekti">
=======
                                <button type="button" class="next" onclick="plusSlides(1)" aria-label="Seuraava projekti">
>>>>>>> 96cf43756513175e3fe1774b914e7d236422bd50
                                    <span class="nuoli-animaatio-oikea">&#10095;</span>
                                </button>
                            </div>
                        </div>
                        <div class="Projekti-teksti">
                            <h3>Tasohyppelypeli</h3>
                            <div class="projekti-sisalto">
                                <p>
                                    Tasohyppelypelissä pelaaja yrittää päästä tason loppuun asti kuolematta hirviöille
                                    ja piikeille. Tasohyppelypeli on alkuaskeleeni peliohjelmointiin, ja siksi koen sen
                                    tärkeäksi tuoda portfolioon.
                                    <br><br>

                                    Projekti on toteutettu käyttäen Godot-pelimoottoria.
                                    <br>
                                    Koodikielenä on toiminut Godotin oma koodikieli GDScript.

                                    <br><br>

                                    Projekti on alkuaskeleeni peliohjelmointiin. Projektin aikana opin koodaamaan
                                    GDScript-koodikielellä.

                                </p>
                                <div class="teknologiat-linkki">
                                    <div class="Teknologia">
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/icon_color.png" alt="godot">
                                            <p>Godot</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="img/gdscript.webp" alt="GDScript">
                                            <p>GDScript</p>
                                        </span>
                                    </div>
                                    <span class="linkkiSivustolleKeskitys">
                                        <span class="linkkiSivustolleSivusto">
                                            <a href="https://kakisam.itch.io/testi-hyppelypeli">Sivustolle</a>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>



            <article class="osaaminen" id="osaaminen">
                <h2 class="osio-otsikko">Osaaminen</h2>

                <div class="osaaminen-grid">

                    <!-- Verkkokehitys ja käyttöliittymät -->
                    <div class="osaaminen-ryhma">
                        <h3>Ohjelmointi</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="img/html.png" alt="HTML">
                                <span>HTML</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/css.png" alt="CSS">
                                <span>CSS</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/js.png" alt="JavaScript">
                                <span>JavaScript</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/programing.png" alt="PHP">
                                <span>PHP</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/mysql.png" alt="MySQL">
                                <span>MySQL</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/icon_color.png" alt="Godot">
                                <span>Godot</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/python.webp" alt="Python">
                                <span>Python</span>
                            </div>

                        </div>
                    </div>


                    <!-- Ohjelmistokehykset ja palvelut -->
                    <div class="osaaminen-ryhma">
                        <h3>Visuaalinen toteutus</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="img/figma.webp" alt="Figma">
                                <span>Figma</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/ps.webp" alt="Adobe Photoshop">
                                <span>Adobe Photoshop</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/canva.webp" alt="Canva">
                                <span>Canva</span>
                            </div>

                        </div>
                    </div>


                    <!-- Data ja kehitystyökalut -->
                    <div class="osaaminen-ryhma">
                        <h3>Tietokanta ja kehitystyökalut</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="img/github.png" alt="GitHub">
                                <span>GitHub</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/Git.png" alt="Git">
                                <span>Git</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/vsc.png" alt="VisualStudioCode">
                                <span>Visual Studio Code</span>
                            </div>

                        </div>
                    </div>


                    <!-- Muotoilu ja työkalut -->
                    <div class="osaaminen-ryhma">
                        <h3>Office-sovellukset</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="img/word.webp" alt="word">
                                <span>Word</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/excel.webp" alt="excel">
                                <span>Excel</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/powerpoint.webp" alt="Powerpoint">
                                <span>Powerpoint</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="img/visio.webp" alt="Visio">
                                <span>Visio</span>
                            </div>

                        </div>
                    </div>

                </div>
            </article>

            <article id="koulutus">
                <h2 class="osio-otsikko">Koulutus</h2>

                <div class="Koulutu-tiedot-keskitys">

                    <div class="koulutus-tiedot">
                        <p class="koulutus-tila">KÄYNNISSÄ</p>
                        <h3>Samiedu</h3>
                        <p>Tieto- ja viestintätekniikka</p>
                        <p>Ohjelmistokehittäjä</p>
                        <p class="Painopisteet">Verkkosivut, tietokanta, visuaalinen toteutus.
                            <br>
                            Versioinhallinta ja rautalankojen toteutus.
                        </p>
                    </div>

                    <div class="koulutus-tiedot">
                        <p class="koulutus-tila">KÄYNNISSÄ</p>
                        <h3>Savonlinnan lyseon lukio</h3>
                        <p>Ylioppilastutkinto</p>
                        <p class="Painopisteet">Kemia, fysiikka, englanti, lyhyt matikka ja äidinkieli.
                        </p>
                    </div>

                </div>
            </article>




            <article class="Yhteydenotto-form" id="yhteydenotto">

                <div class="yhteydenotto-otsikko">
                    <h2 class="osio-otsikko">Ota yhteyttä</h2>
                    <p>Jos sinulla on jokin viesti, kirjoita se alla olevaan lomakkeeseen</p>
                </div>

                <div class="yhteydenotto-sisalto">

                    <!-- Yhteydenottolomake -->
                    <div class="yhteydenotto-lomake">

                        <form action="#yhteydenotto" method="POST">

                            <!-- Honeypot (piilotettu botteja varten) -->
                            <div class="form-ansa" aria-hidden="true">
                                <label for="nettisivu">Älä täytä tätä kenttää</label>
                                <input type="text" id="nettisivu" name="nettisivu" tabindex="-1" autocomplete="off">
                            </div>

                            <!-- Nimi -->
                            <div class="form-kentta">
                                <label for="nimi">NIMI</label>

                                <input type="text" id="nimi" name="nimi" maxlength="100"
                                    value="<?php echo htmlspecialchars($nimi ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>

                                <span class="virhe">
                                    <?php echo $nimiErr ?? ''; ?>
                                </span>
                            </div>

                            <!-- Sähköposti -->
                            <div class="form-kentta">
                                <label for="email">SÄHKÖPOSTI</label>

                                <input type="email" id="email" name="email"
                                    value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>

                                <span class="virhe">
                                    <?php echo $emailErr ?? ''; ?>
                                </span>
                            </div>

                            <!-- Viesti -->
                            <div class="form-kentta">
                                <label for="viesti">VIESTI</label>

                                <textarea id="viesti" name="viesti" rows="5" maxlength="5000"
                                    required><?php echo htmlspecialchars($viesti ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

                                <span class="virhe">
                                    <?php echo $viestiErr ?? ''; ?>
                                </span>
                            </div>

                            <!-- Lähetyspainike -->
                            <input class="laheta-painike" type="submit" value="Lähetä viesti">

                            <!-- Onnistumisilmoitus -->
                            <?php if (!empty($onnistui)): ?>
                                <p class="onnistui">
                                    <?php echo htmlspecialchars($onnistui, ENT_QUOTES, 'UTF-8'); ?>
                                </p>
                            <?php endif; ?>

                        </form>

                    </div>


                    <!-- Yhteystiedot -->
                    <div class="yhteystiedot" id="yhteystiedot">

                        <div class="yhteystieto">
                            <h3>SÄHKÖPOSTI</h3>
                            <a href="mailto:kaapok08@gmail.com">
                                kaapok08@gmail.com
                            </a>
                        </div>

                        <div class="yhteystieto">
                            <h3>SIJAINTI</h3>
                            <p>Savonlinna, Suomi</p>
                        </div>

                        <div class="yhteystieto">
                            <h3>KIELET</h3>
                            <p>Suomi · englanti</p>
                        </div>

                    </div>

                </div>

            </article>
        </section>



        <footer>
            <div class="footer">
                <p class="footer-copyright">
                    © 2026 Kaapo Kivijärvi. Kaikki oikeudet pidätetään.
                </p>

                <div>
                    <a href="https://github.com/Kapelli" target="_blank" rel="noopener" class="footer-github">
                        <img src="img/github.png" alt="GitHub">
                        <span>GitHub</span>
                    </a>
                </div>
            </div>
        </footer>
    </main>

    <script src="js/script.js"></script>
</body>

</html>