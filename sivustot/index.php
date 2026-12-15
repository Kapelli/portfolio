<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaapo Kivijärvi | Portfolio</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <main>
        <!-- <?php include __DIR__ . '/../components/navbar.php'; ?> -->
        <div class="Navbar">
            <div class="NavbarNimi">
                <a href="index.php">Kaapo</a>
            </div>
            <div class="NavbarSisalto">
                <a href="index.php">Työnäytteet</a>
                <a href="index.php">Osaaminen</a>
                <a href="index.php">Tausta</a>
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
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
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
                            01 / 03
                        </div>
                        <div class="slideshow-sisalto">

                            <div class="seuraavanappi">
                                <a class="prev" onclick="plusSlides(-1)">
                                    <span class="nuoli-animaatio">&#10094;</span>
                                </a>

                                <img src="../img/testikuva.png">
                                <!-- Next and previous buttons -->

                                <a class="next" onclick="plusSlides(1)">
                                    <span class="nuoli-animaatio">&#10095;</span>
                                </a>
                            </div>

                            <div style="text-align:center">
                                <span class="dot" onclick="currentSlide(1)"></span>
                                <span class="dot" onclick="currentSlide(2)"></span>
                                <span class="dot" onclick="currentSlide(3)"></span>
                            </div>
                        </div>
                        <div class="numbertext">
                            01 / Projekti
                        </div>
                        <div class="Projekti-teksti">
                            <h2>Pimeäverkko</h2>
                            <div class="projekti-sisalto">
                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex
                                    sapien
                                    vitae
                                    pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus
                                    leo
                                    eu
                                    aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum
                                    egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit
                                    semper
                                    vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos
                                    himenaeos.

                                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex
                                    sapien
                                    vitae
                                    pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus
                                    leo
                                    eu
                                    aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum
                                    egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit
                                    semper
                                    vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos
                                    himenaeos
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
                                02 / 03
                            </div>
                            <div class="slideshow-sisalto">

                                <div class="seuraavanappi">
                                    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                                    <img src="../img/testikuva.png">
                                    <!-- Next and previous buttons -->
                                    <a class="next" onclick="plusSlides(1)">&#10095;</a>
                                </div>

                                <div style="text-align:center">
                                    <span class="dot" onclick="currentSlide(1)"></span>
                                    <span class="dot" onclick="currentSlide(2)"></span>
                                    <span class="dot" onclick="currentSlide(3)"></span>
                                </div>
                            </div>
                            <div class="numbertext">
                                02 / Projekti
                            </div>
                            <div class="Projekti-teksti">
                                <h2>Sählyn tulospalvelu</h2>
                                <div class="projekti-sisalto">
                                    <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex
                                        sapien
                                        vitae
                                        pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus
                                        leo
                                        eu
                                        aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum
                                        egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit
                                        semper
                                        vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos
                                        himenaeos.

                                        Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex
                                        sapien
                                        vitae
                                        pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus
                                        leo
                                        eu
                                        aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum
                                        egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit
                                        semper
                                        vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos
                                        himenaeos
                                    </p>
                                    <!-- TODO LISÄTÄ KEHITYSESSÄ KÄYTETYT TEKNOLOGIA -->
                                </div>
                            </div>
                        </div>

                        <!-- Slideshow container -->
                        <div class="slideshow-container">

                            <!-- Full-width images with number and caption text -->
                            <div class="mySlides fade">
                                <div class="numbertext">
                                    03 / 03
                                </div>
                                <div class="slideshow-sisalto">

                                    <div class="seuraavanappi">
                                        <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                                        <img src="../img/testikuva.png">
                                        <!-- Next and previous buttons -->
                                        <a class="next" onclick="plusSlides(1)">&#10095;</a>
                                    </div>

                                    <div style="text-align:center">
                                        <span class="dot" onclick="currentSlide(1)"></span>
                                        <span class="dot" onclick="currentSlide(2)"></span>
                                        <span class="dot" onclick="currentSlide(3)"></span>
                                    </div>
                                </div>
                                <div class="numbertext">
                                    03 / Projekti
                                </div>
                                <div class="Projekti-teksti">
                                    <h2>LOREM IPSUM</h2>
                                    <div class="projekti-sisalto">
                                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex
                                            sapien
                                            vitae
                                            pellentesque sem placerat. In id cursus mi pretium tellus duis convallis.
                                            Tempus
                                            leo
                                            eu
                                            aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus
                                            bibendum
                                            egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut
                                            hendrerit
                                            semper
                                            vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra
                                            inceptos
                                            himenaeos.

                                            Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex
                                            sapien
                                            vitae
                                            pellentesque sem placerat. In id cursus mi pretium tellus duis convallis.
                                            Tempus
                                            leo
                                            eu
                                            aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus
                                            bibendum
                                            egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut
                                            hendrerit
                                            semper
                                            vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra
                                            inceptos
                                            himenaeos
                                        </p>
                                        <!-- TODO LISÄTÄ KEHITYSESSÄ KÄYTETYT TEKNOLOGIA -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>







            <article>
                <h1>
                    Osaaminen
                </h1>
            </article>



            <article>
                <h1>
                    Koulutus ja kokemus
                </h1>
            </article>




            <article>
                <h1>
                    Ota yhteyttä
                </h1>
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