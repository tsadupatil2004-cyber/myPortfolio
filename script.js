document.getElementById('contactForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value;
    const name = document.getElementById('name').value;

    if (name.length < 2) {
        alert("Please enter a valid name.");
        e.preventDefault();
    }
    
    if (!email.includes("@")) {
        alert("Please enter a valid email address.");
        e.preventDefault();
    }
});