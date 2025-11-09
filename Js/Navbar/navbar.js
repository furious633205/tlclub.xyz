const menuHamburger = document.querySelector(".menu-hamburger")
const navLinks = document.querySelector(".nav-links")
const navbar = document.querySelector(".navbar");
 
menuHamburger.addEventListener('click',()=>{
    navLinks.classList.toggle('mobile-menu')

    if (navbar.classList.contains("scrolled")) {
        navbar.classList.toggle('mobile-menu')
    }

    if (!navLinks.classList.contains("mobile-menu")) {
        if (window.scrollY > 0) {
            navbar.classList.remove('mobile-menu')
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove('mobile-menu')
        }
    }
})

window.addEventListener("scroll", () => {
    if (window.scrollY > 0) {
        if (navLinks.classList.contains("mobile-menu")) {
            if (!navbar.classList.contains("mobile-menu")) {
                navbar.classList.add('mobile-menu')
            }
        } else {
            navbar.classList.add("scrolled");
        }
    } else {
        navbar.classList.remove("scrolled");
    }
});