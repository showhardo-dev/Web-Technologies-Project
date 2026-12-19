var form = document.getElementById("loginForm");
var resultBox = document.getElementById("formResult");

function showError(id, message) {
    document.getElementById("err-" + id).innerHTML = message;
    return false;
}

function clearError(id) {
    document.getElementById("err-" + id).innerHTML = "";
    return true;
}

function validateEmail() {
    var email = document.getElementById("email").value.trim();
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === "") {
        return showError("email", "Email cannot be empty");
    }
    if (!emailPattern.test(email)) {
        return showError("email", "Enter a valid email address");
    }
    return clearError("email");
}

function validatePassword() {
    var password = document.getElementById("password").value;

    if (password === "") {
        return showError("password", "Password cannot be empty");
    }
    if (password.length < 6) {
        return showError("password", "Password must contain at least 6 characters");
    }
    return clearError("password");
}

function validateUserType() {
    if (document.getElementById("userType").value === "") {
        return showError("userType", "Please select a user category");
    }
    return clearError("userType");
}

form.addEventListener("submit", function (event) {
    var emailOk = validateEmail();
    var passwordOk = validatePassword();
    var typeOk = validateUserType();

    if (!emailOk || !passwordOk || !typeOk) {
        event.preventDefault();
        resultBox.className = "result-box error-box";
        resultBox.innerHTML = "Login failed! Please correct the errors shown above.";
    }
});

document.getElementById("email").addEventListener("blur", validateEmail);
document.getElementById("password").addEventListener("blur", validatePassword);
document.getElementById("userType").addEventListener("change", validateUserType);

document.getElementById("showPassword").addEventListener("click", function () {
    document.getElementById("password").type = this.checked ? "text" : "password";
});
