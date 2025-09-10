function validateForm() {

    const email = document.getElementById("email");
    const username = document.getElementById("username");
    const password = document.getElementById("password");
    const birthday = document.getElementById("birthday");
   

    const emailError = email.nextElementSibling;
    const usernameError = username.nextElementSibling;
    const passwordError = password.nextElementSibling;
    const birthdayError = birthday.nextElementSibling;
    

    resetErrors([email, username, password, birthday]);
    clearErrorMessages([emailError, usernameError, passwordError, birthdayError]);
    
    let isValid = true;
    

    if (email.value.trim() === "") {
        showError(email, emailError, "Email is required");
        isValid = false;
    } else if (!validateEmail(email.value.trim())) {
        showError(email, emailError, "Please enter a valid email address");
        isValid = false;
    }
    

    if (username.value.trim() === "") {
        showError(username, usernameError, "Username is required");
        isValid = false;
    } 
    

    if (password.value.trim() === "") {
        showError(password, passwordError, "Password is required");
        isValid = false;
    } else if (password.value.trim().length < 8) {
        showError(password, passwordError, "Password must be 8 characters minimum");
        isValid = false;
    } 
    

    if (birthday.value === "") {
        showError(birthday, birthdayError, "Birthday is required");
        isValid = false;
    } 
    return isValid;
}


function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showError(input, errorElement, message) {
    input.style.borderColor = "#e74c3c";
    errorElement.textContent = message;
    errorElement.style.color = "#e74c3c";
    errorElement.style.fontSize = "14px";
}

function resetErrors(inputs) {
    inputs.forEach(input => {
        input.style.borderColor = "#d4c5a9";
    });
}

function clearErrorMessages(errorElements) {
    errorElements.forEach(element => {
        element.textContent = "";
    });
}


function validateLogin() {
    console.log('validateLogin called');
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');

    if (error) {
        const errorBox = document.getElementById('error-box');
        const usernameField = document.getElementById('username');
        const passwordField = document.getElementById('password');
        const roleField = document.getElementById('login-role');

        let message = '';

        switch (error) {
            case 'empty_fields':
                message = 'All fields are required';
                usernameField.classList.add('error-border');
                passwordField.classList.add('error-border');
                roleField.classList.add('error-border');

                break;
            case 'user_not_found':
                message = 'User not found';
                usernameField.classList.add('error-border');
                break;
            case 'incorrect_password':
                message = 'Incorrect password';
                passwordField.classList.add('error-border');
                break;
            case 'invalid_role':
                message = 'Invalid user role';
                roleField.classList.add('error-border');
                break;
            default:
                message = 'Unknown error occurred';
                break;
        }

        if (errorBox) {
            errorBox.textContent = message;
            errorBox.style.display = "block";
        }
    }
}

window.addEventListener('DOMContentLoaded', validateLogin);


