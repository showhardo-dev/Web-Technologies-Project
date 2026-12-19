// Login form - validation (messages shown with innerHTML only)

const form = document.getElementById("loginForm");
const message = document.getElementById("form_message");

// Show an error under a field (the span id is the field id + "_error")
function setError(id, text) {
    document.getElementById(id + "_error").innerHTML = text;
}

// Check the inputs. Returns true only if there are no errors.
function validateLogin() {
    let valid = true;

    setError("loginid", "");
    setError("password", "");
    message.innerHTML = "";

    const loginId = document.getElementById("loginid").value.trim();
    const password = document.getElementById("password").value;

    // Volunteer ID
    if (loginId === "") {
        setError("loginid", "Volunteer ID cannot be empty");
        valid = false;
    } else if (!/^V[0-9]{3,9}$/i.test(loginId)) {
        setError("loginid", "Enter a valid Volunteer ID, like V001");
        valid = false;
    }

    // Password
    if (password === "") {
        setError("password", "Password cannot be empty");
        valid = false;
    } else if (password.length < 6) {
        setError("password", "Password must contain at least 6 characters");
        valid = false;
    }

    return valid;
}

// Submit event: stop the form ONLY if there is an error.
// If everything is valid, the form is sent to PHP, which validates again.
form.addEventListener("submit", function (event) {
    if (!validateLogin()) {
        event.preventDefault();
        message.innerHTML = "<p class='form-error'>JS validation (browser-side): please correct the errors above and try again.</p>";
    }
});
