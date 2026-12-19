// Shared by the Tasks, Rescue and Animal Care pages.
// Each page has its own validateForm() in tasks.js, rescue.js or animal_care.js.

const form = document.getElementById("recordForm");
const message = document.getElementById("form_message");

// Regular expressions
const namePattern = /^[A-Za-z ]+$/;       // letters and spaces only
const phonePattern = /^01[3-9][0-9]{8}$/; // 017XXXXXXXX (11 digits)

// Today's date as YYYY-MM-DD
const today = new Date().toLocaleDateString("en-CA");

// Get the text of a field without extra spaces
function valueOf(id) {
    return document.getElementById(id).value.trim();
}

// Show an error under a field (the span id is the field id + "_error")
function setError(id, text) {
    document.getElementById(id + "_error").textContent = text;
}

// Show an error if the field is empty. Returns true if it has a value.
function checkRequired(id, label) {
    if (valueOf(id) === "") {
        setError(id, label + " cannot be empty");
        return false;
    }
    return true;
}

// Remove all error messages
function clearErrors() {
    const errors = document.getElementsByClassName("error-msg");
    for (let i = 0; i < errors.length; i++) {
        errors[i].textContent = "";
    }
    message.innerHTML = "";
}

// Submit event: stop the form ONLY if there is an error.
// If everything is valid, the form is sent to PHP, which validates again.
form.addEventListener("submit", function (event) {
    clearErrors();
    if (!validateForm()) {
        event.preventDefault();
        message.innerHTML = "<p class='form-error'>JS validation (browser-side): please correct the errors above and try again.</p>";
    }
});

// Change event: remove a field's error once the user edits it
form.addEventListener("change", function (event) {
    if (document.getElementById(event.target.id + "_error")) {
        setError(event.target.id, "");
    }
});
