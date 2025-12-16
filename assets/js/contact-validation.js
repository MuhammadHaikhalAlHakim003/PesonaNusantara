// Contact Form Validation dengan JavaScript

document.addEventListener("DOMContentLoaded", function () {
    const contactForm = document.getElementById("contactForm");

    if (!contactForm) return;

    // Real-time validation on input
    const nameInput = document.getElementById("name");
    const emailInput = document.getElementById("email");
    const messageInput = document.getElementById("message");

    if (nameInput) {
        nameInput.addEventListener("blur", function () {
            validateName();
        });

        nameInput.addEventListener("input", function () {
            if (this.value.trim() !== "") {
                clearError("name");
            }
        });
    }

    if (emailInput) {
        emailInput.addEventListener("blur", function () {
            validateEmailField();
        });

        emailInput.addEventListener("input", function () {
            if (validateEmail(this.value)) {
                clearError("email");
            }
        });
    }

    if (messageInput) {
        messageInput.addEventListener("blur", function () {
            validateMessage();
        });

        messageInput.addEventListener("input", function () {
            if (this.value.trim() !== "") {
                clearError("message");
            }
        });
    }

    // Form submission with validation
    contactForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const isValid = validateContactForm();

        if (isValid) {
            submitContactForm();
        }
    });

    function validateName() {
        const name = nameInput.value.trim();

        if (!validateRequired(name)) {
            showError("name", "Nama harus diisi");
            return false;
        }

        if (name.length < 3) {
            showError("name", "Nama minimal 3 karakter");
            return false;
        }

        clearError("name");
        return true;
    }

    function validateEmailField() {
        const email = emailInput.value.trim();

        if (!validateRequired(email)) {
            showError("email", "Email harus diisi");
            return false;
        }

        if (!validateEmail(email)) {
            showError("email", "Format email tidak valid");
            return false;
        }

        clearError("email");
        return true;
    }

    function validateMessage() {
        const message = messageInput.value.trim();

        if (!validateRequired(message)) {
            showError("message", "Pesan harus diisi");
            return false;
        }

        if (message.length < 10) {
            showError("message", "Pesan minimal 10 karakter");
            return false;
        }

        clearError("message");
        return true;
    }

    function validateContactForm() {
        const isNameValid = validateName();
        const isEmailValid = validateEmailField();
        const isMessageValid = validateMessage();

        return isNameValid && isEmailValid && isMessageValid;
    }

    function submitContactForm() {
        const submitBtn = document.getElementById("submitBtn");
        const submitText = document.getElementById("submitText");
        const submitLoading = document.getElementById("submitLoading");
        const alertMessage = document.getElementById("alertMessage");

        // Disable button and show loading
        submitBtn.disabled = true;
        submitText.style.display = "none";
        submitLoading.style.display = "inline";

        // Get form data
        const formData = new FormData(contactForm);

        // Submit with animation
        fetch("contact.php", {
            method: "POST",
            body: formData,
        })
            .then((response) => response.text())
            .then((html) => {
                // Parse the response to check for success/error message
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, "text/html");
                const successAlert = doc.querySelector(".alert-success");
                const errorAlert = doc.querySelector(".alert-error");

                if (successAlert) {
                    // Show success message with animation
                    alertMessage.className = "alert alert-success";
                    alertMessage.textContent =
                        "Pesan Anda berhasil dikirim! Terima kasih.";
                    alertMessage.style.display = "block";
                    alertMessage.style.animation = "fadeInDown 0.5s ease";

                    // Clear form
                    contactForm.reset();

                    // Hide success message after 5 seconds
                    setTimeout(() => {
                        alertMessage.style.animation = "fadeOutUp 0.5s ease";
                        setTimeout(() => {
                            alertMessage.style.display = "none";
                        }, 500);
                    }, 5000);
                } else if (errorAlert) {
                    alertMessage.className = "alert alert-error";
                    alertMessage.innerHTML = errorAlert.innerHTML;
                    alertMessage.style.display = "block";
                    alertMessage.style.animation = "shake 0.5s ease";
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                alertMessage.className = "alert alert-error";
                alertMessage.textContent =
                    "Terjadi kesalahan. Silakan coba lagi.";
                alertMessage.style.display = "block";
            })
            .finally(() => {
                // Re-enable button
                submitBtn.disabled = false;
                submitText.style.display = "inline";
                submitLoading.style.display = "none";
            });
    }
});

// Add animation styles
const animationStyles = document.createElement("style");
animationStyles.textContent = `
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeOutUp {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
        20%, 40%, 60%, 80% { transform: translateX(10px); }
    }
`;
document.head.appendChild(animationStyles);
