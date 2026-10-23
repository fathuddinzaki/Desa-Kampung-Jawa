/**
 * Sistem Informasi Desa Kampung Jawa - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Navbar Scroll Effect
    const navbar = document.querySelector('.navbar-custom');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // 2. Auto-hide Alerts after 6 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            try {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            } catch(e) {}
        });
    }, 6000);

    // 3. Password Toggle Functionality
    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const targetInput = document.getElementById(targetId);
            if (targetInput) {
                if (targetInput.type === 'password') {
                    targetInput.type = 'text';
                    this.innerHTML = '<i class="bi bi-eye-slash"></i>';
                } else {
                    targetInput.type = 'password';
                    this.innerHTML = '<i class="bi bi-eye"></i>';
                }
            }
        });
    });
});

// Quick Fill Login Helper for Demo
function quickFillLogin(identifier, password) {
    const inputId = document.getElementById('loginIdentifier');
    const inputPass = document.getElementById('loginPassword');
    if (inputId && inputPass) {
        inputId.value = identifier;
        inputPass.value = password;
        
        // Visual feedback
        inputId.classList.add('is-valid');
        inputPass.classList.add('is-valid');
        setTimeout(() => {
            inputId.classList.remove('is-valid');
            inputPass.classList.remove('is-valid');
        }, 1500);
    }
}

// Image Preview Before Upload
function previewUploadImage(input, previewElementId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewEl = document.getElementById(previewElementId);
            if (previewEl) {
                previewEl.src = e.target.result;
                previewEl.style.display = 'block';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Confirmation helper
function confirmAction(message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?') {
    return confirm(message);
}

// Format Rupiah helper
function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(number);
}