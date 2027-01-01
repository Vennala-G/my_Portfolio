
// 1. Dynamic Welcome Message

let greeting = document.getElementById("greeting");

if (greeting) {
    let hour = new Date().getHours();

    if (hour < 12) {
        greeting.innerHTML = "Good Morning! ☀️";
    } else if (hour < 18) {
        greeting.innerHTML = "Good Afternoon! 🌤️";
    } else {
        greeting.innerHTML = "Good Evening! 🌙";
    }
}


// 2. Contact Me Button

function showMessage() {
    alert("Thank you for visiting my portfolio! Please contact me through the Contact section.");
}


// 3. Mobile Navigation Menu

function toggleMenu() {
    let menu = document.getElementById("nav-links");

    if (menu) {
        menu.classList.toggle("show");
    }
}


// 4. Back to Top Button

let topButton = document.getElementById("backToTop");

window.addEventListener("scroll", function () {
    if (topButton) {
        topButton.style.display =
            window.scrollY > 300 ? "block" : "none";
    }
});

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}
