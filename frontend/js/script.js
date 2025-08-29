document.getElementById("contactForm").addEventListener("submit", function(event) {
        event.preventDefault();

        let name = document.getElementById("name").value.trim();
        let email = document.getElementById("email").value.trim();
        let message = document.getElementById("message").value.trim();
        let errorMsg = document.getElementById("error-msg");

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (name === "" || email === "" || message === "") {
            errorMsg.textContent = "⚠ Please fill in all fields.";
            return;
        }
        if (!emailPattern.test(email)) {
            errorMsg.textContent = "⚠ Please enter a valid email address.";
            return;
        }

        errorMsg.textContent = "";
        alert(`✅ Thank you, ${name}! Your message has been sent.`);
        document.getElementById("contactForm").reset();
    });
document.addEventListener("DOMContentLoaded", function () {
    const fadeElements = document.querySelectorAll(".fade-up");

    function fadeUpOnScroll() {
        fadeElements.forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight - 50) {
                el.classList.add("show");
            }
        });
    }

    window.addEventListener("scroll", fadeUpOnScroll);
    fadeUpOnScroll(); // Run once on page load
});
