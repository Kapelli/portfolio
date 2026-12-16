<?php

// Sessiota käytetään onnistumisviestin siirtämiseen uudelleenohjauksen yli
session_start();

// Yhdistetään tietokantaan
include '../database/db.php';

// Alustetaan virheilmoitukset ja onnistumisviesti
$nimiErr = "";
$emailErr = "";
$viestiErr = "";
$onnistui = $_SESSION["onnistui"] ?? "";
unset($_SESSION["onnistui"]);

$nimi = "";
$email = "";
$viesti = "";

// Tarkistetaan, onko lomake lähetetty
if ($_SERVER["REQUEST_METHOD"] == "POST") {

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
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "* Virheellinen sähköposti";
    }

    // Tarkistetaan viesti
    if (empty($viesti)) {
        $viestiErr = "* Viesti on pakollinen";
    } elseif (mb_strlen($viesti) > 5000) {
        $viestiErr = "* Viesti on liian pitkä";
    }

    // Jos virheitä ei ole, tallennetaan tiedot
    if (
        empty($nimiErr) &&
        empty($emailErr) &&
        empty($viestiErr)
    ) {

        // Valmistellaan SQL-kysely
        $sql = "INSERT INTO yhteydenotot (nimi, email, viesti)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);

        // Sidotaan käyttäjän tiedot kyselyyn
        $stmt->bind_param("sss", $nimi, $email, $viesti);

        // Suoritetaan kysely
        if ($stmt->execute()) {
            // Tallennetaan viesti sessioon ja ohjataan sivu uudelleen GET-pyynnöksi,
            // jotta päivitys ei lähetä lomaketta uudelleen
            $_SESSION["onnistui"] = "Viesti lähetetty onnistuneesti!";

            $stmt->close();
            header("Location: " . strtok($_SERVER["REQUEST_URI"], "?") . "#yhteystiedot");
            exit;

        } else {
            $viestiErr = "* Viestin lähettäminen epäonnistui.";
        }

        // Suljetaan kysely
        $stmt->close();
    }
}

?>


<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaapo Kivijärvi | Portfolio</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

</head>

<body>
    <main>
        <?php include __DIR__ . '/../components/navbar.php'; ?>

        <header id="top">
            <div class="HeaderNimiKeskitys">
                <h1 class="HeaderNimi">

                    <span class="tekstin-korostus">
                        Kaapo
                    </span>
                    Kivijärvi
                </h1>
            </div>
            <p class="TietoaTeksti">
                Hei! Olen Kaapo Kivijärvi. Olen 18-vuotias tieto- ja viestintätekniikan opiskelija Savonlinnasta.
                Toteutan verkkosivuja frontend- että backend-puolella. Frontend-ehitysessä äytän HTML-, CSS- ja
                JavaScript-teknologioita, kun taas backkend-puolella hyödynnän PHP:tä ja MySQL-tietokantoja Olen
                myös
                perehtynyt toteuttamaan pieniä projekteja käyttäen Python -koodikieltä.
            </p>
            <span class="Napit-sivustolle-keskitys">
                <span class="Napit-sivustolle">
                    <a href="#projektit">Projektit</a>
                </span>
                <span class="Napit-sivustolle">
                    <a href="#yhteydenotto">Ota yhteyttä</a>
                </span>
        </header>
        <section>
            <article id="projektit">
                <span class="projektit">
                    <h1>
                        Projektit
                    </h1>
                    <p>
                        Alla näet minun luomia projekteja.
                    </p>

                </span>

                <!-- Slideshow container -->
                <div class="slideshow-container">

                    <!-- Full-width images with number and caption text -->
                    <div class="mySlides fade">
                        <div class="numbertext">
                            1 / 3
                        </div>
                        <div class="slideshow-sisalto">

                            <div class="seuraavanappi">
                                <a class="prev" onclick="plusSlides(-1)">
                                    <span class="nuoli-animaatio-vasen">&#10094;</span>
                                </a>

                                <img src="../img/pimeaverkko.png" alt="Pimeäverkko">
                                <!-- Next and previous buttons -->

                                <a class="next" onclick="plusSlides(1)">
                                    <span class="nuoli-animaatio-oikea">&#10095;</span>
                                </a>
                            </div>
                        </div>
                        <div class="numbertext">
                            1 / Projekti
                        </div>
                        <div class="Projekti-teksti">
                            <h2>Pimeäverkko</h2>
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
                                </p>
                                <div class="teknologiat-linkki">
                                    <div class="Teknologia">
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/html.png" alt="">
                                            <p>HTML</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/css.png" alt="">
                                            <p>CSS</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/js.png" alt="">
                                            <p>JavaScript</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/programing.png" alt="">
                                            <p>PHP</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/logo-mysql-170x115.png" alt="">
                                            <p>MySQL</p>
                                        </span>
                                    </div>
                                    <span class="linkkiSivustolleKeskitys">
                                        <span class="linkkiSivustolleSivusto">
                                            <a href="https://pimea-verkko.freepage.cc/">Sivustolle</a>
                                        </span>
                                        <span class="linkkiSivustolle">
                                            <img src="../img/github.png" alt="">
                                            <a href="https://github.com/Kapelli/pime-verkko/">GitHub</a>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mySlides fade">
                        <div class="numbertext">
                            2 / 3
                        </div>
                        <div class="slideshow-sisalto">

                            <div class="seuraavanappi">
                                <a class="prev" onclick="plusSlides(-1)">
                                    <span class="nuoli-animaatio-vasen">&#10094;</span>
                                </a>

                                <img src="../img/pimeaverkko.png" alt="Salibandyn tulospalvelu">
                                <!-- Next and previous buttons -->

                                <a class="next" onclick="plusSlides(1)">
                                    <span class="nuoli-animaatio-oikea">&#10095;</span>
                                </a>
                            </div>
                        </div>
                        <div class="numbertext">
                            2 / Projekti
                        </div>
                        <div class="Projekti-teksti">
                            <h2>Salibandyn tulospalvelu</h2>
                            <div class="projekti-sisalto">
                                <p>
                                    salibandyn tulospalvelu on sivuston jonka avulla ylläpidetään ja
                                    tilastoidaan pelejä.
                                    <br><br>

                                    Projekti on toteutettu käyttäen HTML-, CSS- ja JavaScript-tekniikoita
                                    käyttöliittymän rakentamiseen sekä PHP:tä ja MySQL-tietokantaa
                                    palvelinpuolen toiminnallisuuksiin ja tietojen tallentamiseen.
                                </p>
                                <div class="teknologiat-linkki">
                                    <div class="Teknologia">
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/html.png" alt="">
                                            <p>HTML</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/css.png" alt="">
                                            <p>CSS</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/js.png" alt="">
                                            <p>JavaScript</p>
                                        </span><span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/programing.png" alt="">
                                            <p>PHP</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/logo-mysql-170x115.png" alt="">
                                            <p>MySQL</p>
                                        </span>
                                    </div>
                                    <span class="linkkiSivustolleKeskitys">
                                        <span class="linkkiSivustolleSivusto">
                                            <a href="https://pimea-verkko.freepage.cc/">Sivustolle</a>
                                        </span>
                                        <span class="linkkiSivustolle">
                                            <img src="../img/github.png" alt="">
                                            <a href="https://github.com/Kapelli/pime-verkko/">GitHub</a>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mySlides fade">
                        <div class="numbertext">
                            3 / 3
                        </div>
                        <div class="slideshow-sisalto">

                            <div class="seuraavanappi">
                                <a class="prev" onclick="plusSlides(-1)">
                                    <span class="nuoli-animaatio-vasen">&#10094;</span>
                                </a>

                                <img src="../img/Screenshot 2026-12-16 191534.png" alt="Tasohyppely peli">
                                <!-- Next and previous buttons -->

                                <a class="next" onclick="plusSlides(1)">
                                    <span class="nuoli-animaatio-oikea">&#10095;</span>
                                </a>
                            </div>
                        </div>
                        <div class="numbertext">
                            3 / Projekti
                        </div>
                        <div class="Projekti-teksti">
                            <h2>Tasohyppely peli</h2>
                            <div class="projekti-sisalto">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus
                                    ex sapien vitae pellentesque sem placerat. In id cursus mi pretium
                                    tellus duis convallis. Tempus leo eu aenean sed diam urna tempor.
                                    Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis
                                    massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper
                                    vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra
                                    inceptos himenaeos.
                                    <br><br>

                                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus
                                    ex sapien vitae pellentesque sem placerat. In id cursus mi pretium
                                    tellus duis convallis. Tempus leo eu aenean sed diam urna tempor.
                                    Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis
                                    massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper
                                    vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra
                                    inceptos himenaeos.
                                </p>
                                <div class="teknologiat-linkki">
                                    <div class="Teknologia">
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/icon_color.png" alt="godot">
                                            <p>Godot</p>
                                        </span>
                                        <span class="TeknolgiaKuvaTeksti">
                                            <img src="../img/1735748872gdscript16x9a640w360h.webp" alt="GDScript">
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
                <h1>Osaaminen</h1>

                <div class="osaaminen-grid">

                    <!-- Verkkokehitys ja käyttöliittymät -->
                    <div class="osaaminen-ryhma">
                        <h3>Ohjelmointi</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="../img/html.png" alt="HTML">
                                <span>HTML</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/css.png" alt="CSS">
                                <span>CSS</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/js.png" alt="JavaScript">
                                <span>JavaScript</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/programing.png" alt="PHP">
                                <span>PHP</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/logo-mysql-170x115.png" alt="MySQL">
                                <span>MySQL</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/icon_color.png" alt="Godot">
                                <span>Godot</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/Python-logo-notext.svg.webp" alt="Python">
                                <span>Python</span>
                            </div>

                        </div>
                    </div>


                    <!-- Ohjelmistokehykset ja palvelut -->
                    <div class="osaaminen-ryhma">
                        <h3>Visuaalinen toteutus</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="../img/Figma-logo.svg.webp" alt="Figma">
                                <span>Figma</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/Adobe_Photoshop_CC_icon.svg.webp" alt="Adobe Photoshop">
                                <span>Adobe Photoshop</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/canva-icon-logo-symbol-free-png.webp" alt="Canva">
                                <span>Canva</span>
                            </div>

                        </div>
                    </div>


                    <!-- Data ja kehitystyökalut -->
                    <div class="osaaminen-ryhma">
                        <h3>Tietokanta ja kehitystyökalut</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="../img/github.png" alt="GitHub">
                                <span>GitHub</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/Git.png" alt="Git">
                                <span>Git</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/code-stable.png" alt="VisualStudioCode">
                                <span>Visual Studio Code</span>
                            </div>

                        </div>
                    </div>


                    <!-- Muotoilu ja työkalut -->
                    <div class="osaaminen-ryhma">
                        <h3>Office sovellus</h3>

                        <div class="osaaminen-lista">

                            <div class="osaaminen-kortti">
                                <img src="../img/Microsoft_Office_Word_(2025–present).svg.webp" alt="word">
                                <span>Word</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/Microsoft_Office_Excel_(2025–present).svg.webp" alt="excel">
                                <span>Excel</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/Microsoft_Office_PowerPoint_(2025–present).svg.webp" alt="Powerpoint">
                                <span>Powerpoint</span>
                            </div>

                            <div class="osaaminen-kortti">
                                <img src="../img/Microsoft_Office_Visio_(2019).svg.webp" alt="Visio">
                                <span>Visio</span>
                            </div>

                        </div>
                    </div>

                </div>
            </article>

            <article id="koulutus">
                <h1>Koulutus</h1>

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
                        <p class="koulutus-tila"> KÄYNNISSÄ</p>
                        <h3>Savonlinnan lyseon lukio</h3>
                        <p>Ylioppilastutkinto</p>
                        <p class="Painopisteet"> Kemia, fysiikka, englanti, lyhyt matikka ja englanti.
                        </p>
                    </div>

                </div>
            </article>




            <article class="Yhteydenotto-form" id="yhteydenotto">

                <div class="yhteydenotto-otsikko">
                    <h1 class="Ota-yhteytta">Ota yhteyttä</h1>
                    <p>Ota yhteyttä sähköpostitse tai puhelimitse.</p>
                </div>

                <div class="yhteydenotto-sisalto">

                    <!-- Yhteydenottolomake -->
                    <div class="yhteydenotto-lomake">

                        <form action="#yhteystiedot" method="POST">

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
                                    <?php echo $onnistui; ?>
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
                            <h3>PUHELINNUMERO</h3>
                            <a href="tel:+358456094448">
                                +358 45 6094448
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

                <div class="footer-github">
                    <a href="https://github.com/Kapelli" target="_blank" class="footer-github">
                        <img src="../img/github.png" alt="GitHub">
                        <span>GitHub</span>
                    </a>
                </div>
        </footer>
    </main>

    <script src="../js/script.js"></script>
</body>

</html>