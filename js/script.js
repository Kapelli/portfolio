let slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
  showSlides(slideIndex += n);
}

function showSlides(n) {
  let slides = document.getElementsByClassName("mySlides");

  if (n > slides.length) { slideIndex = 1; }
  if (n < 1) { slideIndex = slides.length; }

  // Piilotetaan kaikki diat
  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }

  // Näytetään nykyinen dia
  slides[slideIndex - 1].style.display = "block";
}


// Burger-valikko
const burger = document.querySelector(".NavbarBurger");
const navMenu = document.querySelector(".NavbarSisalto");

function setMenu(open) {
  if (!burger || !navMenu) return;
  navMenu.classList.toggle("open", open);
  burger.setAttribute("aria-expanded", open);
  burger.setAttribute("aria-label", open ? "Sulje valikko" : "Avaa valikko");
}

if (burger && navMenu) {
  burger.addEventListener("click", () => {
    setMenu(!navMenu.classList.contains("open"));
  });

  // Suljetaan valikko, kun linkkiä klikataan
  navMenu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => setMenu(false));
  });

  // Suljetaan valikko Escape-näppäimellä
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") setMenu(false);
  });

  // Suljetaan valikko, kun näyttö levenee yli 800px
  window.matchMedia("(min-width: 801px)").addEventListener("change", (e) => {
    if (e.matches) setMenu(false);
  });
}
