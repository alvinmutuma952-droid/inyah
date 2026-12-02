// =======================================
// Sticky Navbar Shadow
// =======================================

window.addEventListener("scroll", function () {

    const navbar = document.querySelector(".navbar");

    if (window.scrollY > 50) {

        navbar.classList.add("shadow");

    } else {

        navbar.classList.remove("shadow");

    }

});

// =======================================
// Back To Top Button
// =======================================

const topBtn = document.getElementById("topBtn");

window.addEventListener("scroll", function () {

    if (window.pageYOffset > 300) {

        topBtn.style.display = "block";

    } else {

        topBtn.style.display = "none";

    }

});

topBtn.addEventListener("click", function () {

    window.scrollTo({

        top: 0,

        behavior: "smooth"

    });

});

// =======================================
// Smooth Scroll
// =======================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {

    anchor.addEventListener("click", function (e) {

        e.preventDefault();

        const target = document.querySelector(this.getAttribute("href"));

        if (target) {

            target.scrollIntoView({

                behavior: "smooth"

            });

        }

    });

});

// =======================================
// Counter Animation
// =======================================

const counters = document.querySelectorAll(".counter");

const speed = 100;

const animateCounter = (counter) => {

    const target = parseInt(counter.innerText.replace(/\D/g, ""));

    let count = 0;

    const update = () => {

        const increment = Math.ceil(target / speed);

        count += increment;

        if (count < target) {

            counter.innerText = count + "+";

            requestAnimationFrame(update);

        } else {

            counter.innerText = target + "+";

        }

    };

    update();

};

const observer = new IntersectionObserver(entries => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {

            animateCounter(entry.target);

            observer.unobserve(entry.target);

        }

    });

});

counters.forEach(counter => {

    observer.observe(counter);

});

// =======================================
// Fade-in Animation
// =======================================

const elements = document.querySelectorAll(

    ".service-card, .feature-box, .card"

);

const reveal = new IntersectionObserver(entries => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {

            entry.target.style.opacity = "1";

            entry.target.style.transform = "translateY(0)";

        }

    });

});

elements.forEach(el => {

    el.style.opacity = "0";

    el.style.transform = "translateY(40px)";

    el.style.transition = ".7s";

    reveal.observe(el);

});