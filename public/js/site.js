const toggle = document.querySelector("[data-nav-toggle]");
const nav = document.querySelector("[data-nav]");

toggle?.addEventListener("click", () => {
    const open = nav.classList.toggle("is-open");
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
});


document.addEventListener('DOMContentLoaded', function () {
    const slider = document.getElementById('hero-slider');
    
    if (slider) {
        const slides = slider.querySelectorAll('.slide');
        
        // Only run the slider if there are 2 or more images
        if (slides.length > 1) {
            let currentIndex = 0;
            
            setInterval(() => {
                // Remove active class from current image
                slides[currentIndex].classList.remove('active');
                
                // Calculate the next index (loop back to 0 if at the end)
                currentIndex = (currentIndex + 1) % slides.length;
                
                // Add active class to the new image
                slides[currentIndex].classList.add('active');
            }, 4000); // Changes image every 4 seconds (4000ms)
        }
    }
});
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.nav');

    function updateNavbar() {
        if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    // Run on load (in case the page is refreshed while scrolled down)
    updateNavbar();

    // Run on scroll
    window.addEventListener('scroll', updateNavbar);
});

document.addEventListener('DOMContentLoaded', function () {
    // 1. Handle the Services Dropdown Click
    const menuParent = document.getElementById('services-menu');
    const menuToggle = document.getElementById('services-toggle');

    if (menuToggle) {
        menuToggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation(); // Prevents immediate closing
            menuParent.classList.toggle('is-open');
        });
    }

    // Close the dropdown if clicking anywhere else on the page
    document.addEventListener('click', function (e) {
        if (menuParent && !menuParent.contains(e.target)) {
            menuParent.classList.remove('is-open');
        }
    });

    // 2. Handle Mobile Menu Toggle (if you have the hamburger icon)
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navLinks = document.getElementById('site-nav');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            navLinks.classList.toggle('is-open');
        });
    }
});