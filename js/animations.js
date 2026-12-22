console.log("Animations de scroll chargées");
document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(".apparition-scroll");

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add("visible");

                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.15
    });

    elements.forEach(function (element) {

        observer.observe(element);

    });

});