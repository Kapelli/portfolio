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
                        <div class="numbertext">1 / 3</div>
                        <img src="../img/pasi.png" style="width:100%">
                        <div class="Projekti-teksti">Caption Text</div>
                    </div>

                    <div class="mySlides fade">
                        <div class="numbertext">2 / 3</div>
                        <img src="../img/pasi.png" style=" width:100%">
                        <div class="Projekti-teksti">Caption Two</div>
                    </div>

                    <div class="mySlides fade">
                        <div class="numbertext">3 / 3</div>
                        <img src="../img/pasi.png" style="width:100%">
                        <div class="Projekti-teksti">Caption Three</div>
                    </div>

                    <!-- Next and previous buttons -->
                    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                    <a class="next" onclick="plusSlides(1)">&#10095;</a>
                </div>
                <br>

                <!-- The dots/circles -->
                <div style="text-align:center">
                    <span class="dot" onclick="currentSlide(1)"></span>
                    <span class="dot" onclick="currentSlide(2)"></span>
                    <span class="dot" onclick="currentSlide(3)"></span>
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