// Authentication Form Validation (Login & Register)

document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    // Login Form Validation
    if (loginForm) {
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");

        loginForm.addEventListener("submit", function (e) {
            let isValid = true;

            // Validate email
            if (!validateRequired(emailInput.value)) {
                showError("email", "Email harus diisi");
                isValid = false;
            } else if (!validateEmail(emailInput.value)) {
                showError("email", "Format email tidak valid");
                isValid = false;
            } else {
                clearError("email");
            }

            // Validate password
            if (!validateRequired(passwordInput.value)) {
                showError("password", "Password harus diisi");
                isValid = false;
            } else {
                clearError("password");
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Real-time validation
        emailInput.addEventListener("input", function () {
            if (validateEmail(this.value)) {
                clearError("email");
            }
        });

        passwordInput.addEventListener("input", function () {
            if (validateRequired(this.value)) {
                clearError("password");
            }
        });
    }

    // Register Form Validation
    if (registerForm) {
        const nameInput = document.getElementById("name");
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        const confirmPasswordInput =
            document.getElementById("confirm_password");

        registerForm.addEventListener("submit", function (e) {
            let isValid = true;

            // Validate name
            if (!validateRequired(nameInput.value)) {
                showError("name", "Nama harus diisi");
                isValid = false;
            } else if (nameInput.value.trim().length < 3) {
                showError("name", "Nama minimal 3 karakter");
                isValid = false;
            } else {
                clearError("name");
            }

            // Validate email
            if (!validateRequired(emailInput.value)) {
                showError("email", "Email harus diisi");
                isValid = false;
            } else if (!validateEmail(emailInput.value)) {
                showError("email", "Format email tidak valid");
                isValid = false;
            } else {
                clearError("email");
            }

            // Validate password
            if (!validateRequired(passwordInput.value)) {
                showError("password", "Password harus diisi");
                isValid = false;
            } else if (!validateMinLength(passwordInput.value, 6)) {
                showError("password", "Password minimal 6 karakter");
                isValid = false;
            } else {
                clearError("password");
            }

            // Validate confirm password
            if (!validateRequired(confirmPasswordInput.value)) {
                showError("confirmPassword", "Konfirmasi password harus diisi");
                isValid = false;
            } else if (passwordInput.value !== confirmPasswordInput.value) {
                showError(
                    "confirmPassword",
                    "Password dan konfirmasi password tidak cocok"
                );
                isValid = false;
            } else {
                clearError("confirmPassword");
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Real-time validation
        nameInput.addEventListener("input", function () {
            if (validateRequired(this.value) && this.value.trim().length >= 3) {
                clearError("name");
            }
        });

        emailInput.addEventListener("input", function () {
            if (validateEmail(this.value)) {
                clearError("email");
            }
        });

        passwordInput.addEventListener("input", function () {
            if (validateMinLength(this.value, 6)) {
                clearError("password");
            }
            // Re-validate confirm password if it has a value
            if (
                confirmPasswordInput.value &&
                this.value === confirmPasswordInput.value
            ) {
                clearError("confirmPassword");
            }
        });

        confirmPasswordInput.addEventListener("input", function () {
            if (this.value === passwordInput.value) {
                clearError("confirmPassword");
            }
        });
    }
});
