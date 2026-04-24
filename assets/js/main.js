// Toggle Password Visibility
function togglePassword() {
    const field = document.getElementById('passwordField');
    const icon = document.getElementById('toggleIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

// Role Toggle for Login
document.addEventListener('DOMContentLoaded', function() {
    const residentRadio = document.getElementById('resident');
    const adminRadio = document.getElementById('admin');
    const roleInput = document.getElementById('loginRoleInput');
    const signupPrompt = document.getElementById('signupPrompt');
    const adminPrompt = document.getElementById('adminPrompt');

    if(residentRadio && adminRadio) {
        function updateRoleUI() {
            if (adminRadio.checked) {
                roleInput.value = 'admin';
                signupPrompt.classList.add('d-none');
                adminPrompt.classList.remove('d-none');
            } else {
                roleInput.value = 'resident';
                signupPrompt.classList.remove('d-none');
                adminPrompt.classList.add('d-none');
            }
        }
        
        residentRadio.addEventListener('change', updateRoleUI);
        adminRadio.addEventListener('change', updateRoleUI);
        updateRoleUI();
    }

    // Password Match Validation for Signup
    const pass1 = document.getElementById('pass1');
    const pass2 = document.getElementById('pass2');
    
    if(pass1 && pass2) {
        function validatePassword() {
            if (pass1.value !== pass2.value) {
                pass2.setCustomValidity("Passwords don't match");
            } else {
                pass2.setCustomValidity('');
            }
        }
        
        pass1.onchange = validatePassword;
        pass2.onkeyup = validatePassword;
    }

    // Display URL Parameters as Alerts
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const success = urlParams.get('success');
    const alertContainer = document.getElementById('alertContainer');
    
    if(alertContainer) {
        if(error) {
            alertContainer.innerHTML = `<div class="alert alert-danger py-2">${error}</div>`;
        }
        if(success) {
            alertContainer.innerHTML = `<div class="alert alert-success py-2">${success}</div>`;
        }
    }
});