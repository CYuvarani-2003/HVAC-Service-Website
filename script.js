document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault(); // prevent default form submission

    let name = document.getElementById("name").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let email = document.getElementById("email").value.trim();
    let message = document.getElementById("message").value.trim();
    let valid = true;

    // Clear previous error messages
    ["nameError","phoneError","emailError","messageError"].forEach(id => {
        document.getElementById(id).innerHTML = "";
    });
    document.getElementById("successMsg").innerHTML = "";

    // Name validation
    if (!name) {
        document.getElementById("nameError").innerHTML = "Name is required";
        valid = false;
    }

    // Phone validation
    let phonePattern = /^[0-9+ ]{8,15}$/;
    if (!phone) {
        document.getElementById("phoneError").innerHTML = "Phone number is required";
        valid = false;
    } else if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").innerHTML = "Enter a valid phone number";
        valid = false;
    }

    // Email validation
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email) {
        document.getElementById("emailError").innerHTML = "Email is required";
        valid = false;
    } else if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML = "Enter a valid email";
        valid = false;
    }

    // Message validation
    if (!message) {
        document.getElementById("messageError").innerHTML = "Message is required";
        valid = false;
    }

    // Submit form via AJAX if valid
    if (valid) {
        let formData = new FormData(this);

        fetch("save_contact.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById("successMsg").innerHTML = data;
            document.getElementById("contactForm").reset();
        })
        .catch(error => console.error("Error:", error));
    }
});
