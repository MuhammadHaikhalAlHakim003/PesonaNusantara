// Main JavaScript File untuk Pesona Nusantara

// Mobile Menu Toggle
document.addEventListener("DOMContentLoaded", function () {
    const mobileMenuToggle = document.getElementById("mobileMenuToggle");
    const navMenu = document.getElementById("navMenu");

    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener("click", function () {
            navMenu.classList.toggle("active");
            this.classList.toggle("active");
        });
    }

    // Update cart count on page load
    updateCartCount();

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                target.scrollIntoView({
                    behavior: "smooth",
                });
            }
        });
    });
});

// Show Alert Function
function showAlert(type, message, duration = 3000) {
    const alertContainer = document.getElementById("alertContainer");

    const alert = document.createElement("div");
    alert.className = `alert alert-${type}`;
    alert.style.animation = "slideInRight 0.3s ease";
    alert.textContent = message;

    alertContainer.appendChild(alert);

    setTimeout(() => {
        alert.style.animation = "slideOutRight 0.3s ease";
        setTimeout(() => {
            alert.remove();
        }, 300);
    }, duration);
}

// Add CSS animations for alerts
const style = document.createElement("style");
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .alert-container .alert {
        margin-bottom: 10px;
    }
`;
document.head.appendChild(style);

// Update Cart Count
function updateCartCount() {
    fetch("ajax/cart.php?action=count")
        .then((response) => response.json())
        .then((data) => {
            const cartCount = document.getElementById("cartCount");
            if (cartCount && data.success) {
                cartCount.textContent = data.count || 0;
            }
        })
        .catch((error) => console.error("Error updating cart count:", error));
}

// Add to Cart Function (for product detail page)
function addToCart(productId) {
    const quantityInput = document.getElementById("quantity");
    const quantity = quantityInput ? quantityInput.value : 1;

    const submitBtn = document.querySelector(".btn-primary");
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = "Menambahkan...";

    fetch("ajax/cart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `action=add&product_id=${productId}&quantity=${quantity}`,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                showAlert(
                    "success",
                    "Produk berhasil ditambahkan ke keranjang!"
                );
                updateCartCount();
                if (quantityInput) quantityInput.value = 1;
            } else {
                showAlert("error", data.message || "Gagal menambahkan produk");
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            showAlert("error", "Terjadi kesalahan saat menambahkan produk");
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
}

// Form Validation Helper
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validateRequired(value) {
    return value.trim() !== "";
}

function validateMinLength(value, minLength) {
    return value.length >= minLength;
}

// Show Error Message
function showError(inputId, message) {
    const errorElement = document.getElementById(inputId + "Error");
    const inputElement = document.getElementById(inputId);

    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = "block";
    }

    if (inputElement) {
        inputElement.classList.add("error");
        inputElement.style.borderColor = "#ef4444";
    }
}

// Clear Error Message
function clearError(inputId) {
    const errorElement = document.getElementById(inputId + "Error");
    const inputElement = document.getElementById(inputId);

    if (errorElement) {
        errorElement.textContent = "";
        errorElement.style.display = "none";
    }

    if (inputElement) {
        inputElement.classList.remove("error");
        inputElement.style.borderColor = "#e5e7eb";
    }
}

// Debounce function for search
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Format currency
function formatCurrency(amount) {
    return "Rp " + new Intl.NumberFormat("id-ID").format(amount);
}

// Confirm Delete
function confirmDelete(
    message = "Apakah Anda yakin ingin menghapus data ini?"
) {
    return confirm(message);
}

// Loading Spinner
function showLoading() {
    const loader = document.createElement("div");
    loader.id = "loadingSpinner";
    loader.innerHTML = '<div class="spinner"></div>';
    loader.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;

    const spinnerStyle = document.createElement("style");
    spinnerStyle.textContent = `
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #2563eb;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    `;

    document.head.appendChild(spinnerStyle);
    document.body.appendChild(loader);
}

function hideLoading() {
    const loader = document.getElementById("loadingSpinner");
    if (loader) {
        loader.remove();
    }
}

// Image Preview
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
            const preview = document.getElementById(previewId);
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = "block";
            }
        };

        reader.readAsDataURL(input.files[0]);
    }
}

// Auto-hide alerts after 5 seconds
document.addEventListener("DOMContentLoaded", function () {
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s";
            alert.style.opacity = "0";
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });
});
