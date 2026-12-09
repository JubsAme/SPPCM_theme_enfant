console.log("JavaScript du carrousel chargé");

document.addEventListener("DOMContentLoaded", function () {

    const carousel = document.querySelector(".carousel-actualites");

    if (!carousel) return;

    const piste = carousel.querySelector(".carousel-piste");
    const groupes = carousel.querySelectorAll(".carousel-groupe");
    const pastilles = carousel.querySelectorAll(".carousel-pastille");

    if (!piste || groupes.length === 0) return;

    let index = 0;
    let intervalle;


    // AFFICHER LA DIAPOSITIVE


    function afficherSlide() {

        piste.style.transform = `translateX(-${index * 100}%)`;

        pastilles.forEach(function (pastille, i) {

            pastille.classList.toggle("active", i === index);
            pastille.setAttribute("aria-current", i === index ? "true" : "false");

        });

    }


    // DÉFILEMENT AUTOMATIQUE


    function demarrerDefilement() {

        clearInterval(intervalle);

        if (groupes.length <= 1) return;

        intervalle = setInterval(function () {

            index = (index + 1) % groupes.length;

            afficherSlide();

        }, 8000);

    }


    // CLIC SUR UNE PASTILLE


    pastilles.forEach(function (pastille, i) {

        pastille.addEventListener("click", function () {

            index = i;

            afficherSlide();

            // Réinitialiser le délai automatique
            demarrerDefilement();

        });

    });

    // Afficher le premier groupe d'actualités
    afficherSlide();

    // Démarrer le défilement automatique
    demarrerDefilement();

});