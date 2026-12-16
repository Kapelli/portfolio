< <?php

// Yhdistetään tietokantaan
include '../database/db.php';

// Alustetaan virheilmoitukset ja onnistumisviesti
$nimiErr = "";
$emailErr = "";
$viestiErr = "";
$onnistui = "";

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
            $onnistui = "Viesti lähetetty onnistuneesti!";

            // Tyhjennetään lomakkeen kentät
            $nimi = "";
            $email = "";
            $viesti = "";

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

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
            rel="stylesheet">

    </head>

    <body>
        <main>
            <!-- <?php include __DIR__ . '/../components/navbar.php'; ?> -->
            <div class="Navbar">
                <div class="NavbarNimi">
                    <a href="index.php">Kaapo</a>
                </div>
                <div class="NavbarSisalto">
                    <a href="index.php">Projektit</a>
                    <a href="index.php">Osaaminen</a>
                    <a href="index.php">Koulutus</a>
                    <a href="index.php">Yhteystiedot</a>
                </div>
            </div>

            <header>
                <div class="HeaderNimiKeskitys">
                    <p class="HeaderNimi">
                        Kaapo Kivijärvi
                    </p>
                </div>
                <p class="TietoaTeksti">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                    et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                    aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum
                    dolore eu
                    fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                    deserunt mollit anim id est laborum.
                </p>
            </header>
            <section>
                <article class="article">
                    <h1>
                        Projektit
                    </h1>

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
                                        <span class="nuoli-animaatio">&#10094;</span>
                                    </a>

                                    <img src="../img/pimeaverkko.png">
                                    <!-- Next and previous buttons -->

                                    <a class="next" onclick="plusSlides(1)">
                                        <span class="nuoli-animaatio">&#10095;</span>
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
                                            </span><span class="TeknolgiaKuvaTeksti">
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















                        <!-- Slideshow container -->
                        <div class="slideshow-container">

                            <!-- Full-width images with number and caption text -->
                            <div class="mySlides fade">
                                <div class="numbertext">
                                    2 / 3
                                </div>
                                <div class="slideshow-sisalto">

                                    <div class="seuraavanappi">
                                        <a class="prev" onclick="plusSlides(-1)">
                                            <span class="nuoli-animaatio">&#10094;</span>
                                        </a>

                                        <img src="../img/pimeaverkko.png">
                                        <!-- Next and previous buttons -->

                                        <a class="next" onclick="plusSlides(1)">
                                            <span class="nuoli-animaatio">&#10095;</span>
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
                                                </span><span class="TeknolgiaKuvaTeksti">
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




















                            <!-- Slideshow container -->
                            <div class="slideshow-container">

                                <!-- Full-width images with number and caption text -->
                                <div class="mySlides fade">
                                    <div class="numbertext">
                                        3 / 3
                                    </div>
                                    <div class="slideshow-sisalto">

                                        <div class="seuraavanappi">
                                            <a class="prev" onclick="plusSlides(-1)">
                                                <span class="nuoli-animaatio">&#10094;</span>
                                            </a>

                                            <img src="../img/Screenshot 2026-12-16 191534.png">
                                            <!-- Next and previous buttons -->

                                            <a class="next" onclick="plusSlides(1)">
                                                <span class="nuoli-animaatio">&#10095;</span>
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
                                                        <p>Godot</p>
                                                    </span>
                                                </div>
                                                <span class="linkkiSivustolleKeskitys">
                                                    <span class="linkkiSivustolleSivusto">
                                                        <a
                                                            href="https://kakisam.itch.io/testi-hyppelypeli">Sivustolle</a>
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                </article>



                <article class="osaaminen">
                    <h1>Osaaminen</h1>

                    <div class="osaaminen-grid">

                        <!-- Verkkokehitys ja käyttöliittymät -->
                        <div class="osaaminen-ryhma">
                            <h3>Frontend ja backend</h3>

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
                                    <img src="../img/Microsoft_Office_PowerPoint_(2025–present).svg.webp"
                                        alt="Powerpoint">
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

                <article>
                    <h1>Koulutus</h1>

                    <div class="Koulutu-tiedot-keskitys">

                        <div class="koulutus-tiedot">
                            <p class="koulutus-tila">KÄYNNISSÄ</p>
                            <h3>Samiedu</h3>
                            <p>Tieto- ja viestintätekniikka</p>
                            <p>Ohjelmistokehittäjä</p>
                            <p class="Painopisteet">Painopisteet: Verkkosivut, tietokanta, visuaalinen toteutus.
                                <br>
                                Ohjelmistokehittäjänä toiminen.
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




                <article class="Yhteydenotto-form">

                    <div class="yhteydenotto-otsikko">
                        <h1 class="Ota-yhteytta">Ota yhteyttä.</h1>
                        <p>Ota yhteyttä sähköpostitse tai puhelimitse.</p>
                    </div>

                    <div class="yhteydenotto-sisalto">

                        <!-- Yhteydenottolomake -->
                        <div class="yhteydenotto-lomake">

                            <form action="" method="POST">

                                <!-- Nimi -->
                                <div class="form-kentta">
                                    <label for="nimi">NIMI</label>

                                    <input type="text" id="nimi" name="nimi" maxlength="100"
                                        value="<?php echo htmlspecialchars($nimi ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                        required>

                                    <span class="virhe">
                                        <?php echo $nimiErr ?? ''; ?>
                                    </span>
                                </div>

                                <!-- Sähköposti -->
                                <div class="form-kentta">
                                    <label for="email">SÄHKÖPOSTI</label>

                                    <input type="email" id="email" name="email"
                                        value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                        required>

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
                        <div class="yhteystiedot">

                            <div class="yhteystieto">
                                <h3>SÄHKÖPOSTI</h3>
                                <a href="mailto:kaapok08@gmail.com">
                                    kaapok08@gmail.com
                                </a>
                            </div>

                            <div class="yhteystieto">
                                <h3>PUHELINNUMERO</h3>
                                <a href="tel:+358401234567">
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
                    <a href="https://github.com/Kapelli">GitHub</a>
                </div>
            </footer>
        </main>

        <script src="../js/script.js"></script>
    </body>

    </html>