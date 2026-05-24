const links = document.querySelectorAll(".nav-link");

links.forEach((link) => {
    link.addEventListener("click", function (e) {
        e.preventDefault();

        const url = this.href;

        gsap.to(".folder-page", {
            duration: 0.5,
            x: -250,
            rotateY: 20,
            scale: 0.9,
            opacity: 0,
            ease: "power2.inOut",

            onComplete() {
                window.location.href = url;
            },
        });
    });
});
