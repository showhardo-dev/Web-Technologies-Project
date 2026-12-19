var form = document.getElementById("staffRegisterForm");
var resultBox = document.getElementById("formResult");

function showError(id, message) {
    document.getElementById("err-" + id).innerHTML = message;
    return false;
}

function clearError(id) {
    document.getElementById("err-" + id).innerHTML = "";
    return true;
}

function getValue(id) {
    return document.getElementById(id).value.trim();
}

function validateName() {
    var name = getValue("fullName");
    var namePattern = /^[A-Za-z ]+$/;

    if (name === "") {
        return showError("fullName", "Name cannot be empty");
    }
    if (!namePattern.test(name)) {
        return showError("fullName", "Name should contain only letters");
    }
    return clearError("fullName");
}

function validateEmail() {
    var email = getValue("email");
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === "") {
        return showError("email", "Email cannot be empty");
    }
    if (!emailPattern.test(email)) {
        return showError("email", "Enter a valid email address");
    }
    return clearError("email");
}

function validatePhone() {
    var phone = getValue("phone");
    var phonePattern = /^01[3-9][0-9]{8}$/;

    if (phone === "") {
        return showError("phone", "Phone number cannot be empty");
    }
    if (!/^[0-9]+$/.test(phone)) {
        return showError("phone", "Phone number must contain only digits");
    }
    if (!phonePattern.test(phone)) {
        return showError("phone", "Phone must be 11 digits and start with 013-019 (e.g. 017XXXXXXXX)");
    }
    return clearError("phone");
}

function validatePassword() {
    var password = document.getElementById("password").value;

    if (password === "") {
        return showError("password", "Password cannot be empty");
    }
    if (password.length < 6) {
        return showError("password", "Password must contain at least 6 characters");
    }
    if (!/[0-9]/.test(password)) {
        return showError("password", "Password is too weak (add at least one number)");
    }
    return clearError("password");
}

function validateConfirmPassword() {
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirmPassword").value;

    if (confirm === "") {
        return showError("confirmPassword", "Please confirm your password");
    }
    if (password !== confirm) {
        return showError("confirmPassword", "Passwords do not match");
    }
    return clearError("confirmPassword");
}

function validateStaffId() {
    var staffId = getValue("staffId");
    var staffIdPattern = /^STF-[0-9]{4}$/;

    if (staffId === "") {
        return showError("staffId", "Staff ID cannot be empty");
    }
    if (!staffIdPattern.test(staffId)) {
        return showError("staffId", "Staff ID must look like STF-1001 (STF- followed by 4 digits)");
    }
    return clearError("staffId");
}

function validateDesignation() {
    if (getValue("designation") === "") {
        return showError("designation", "Please select your designation");
    }
    return clearError("designation");
}

function validateShift() {
    var shifts = document.getElementsByName("shift");
    var selected = false;

    for (var i = 0; i < shifts.length; i++) {
        if (shifts[i].checked) {
            selected = true;
        }
    }
    if (!selected) {
        return showError("shift", "Please select a work shift");
    }
    return clearError("shift");
}

function validateJoiningDate() {
    var joiningDate = getValue("joiningDate");

    if (joiningDate === "") {
        return showError("joiningDate", "Joining date cannot be empty");
    }

    var now = new Date();
    var month = String(now.getMonth() + 1);
    var day = String(now.getDate());
    if (month.length < 2) { month = "0" + month; }
    if (day.length < 2) { day = "0" + day; }
    var today = now.getFullYear() + "-" + month + "-" + day;

    if (joiningDate > today) {
        return showError("joiningDate", "Joining date cannot be in the future");
    }
    return clearError("joiningDate");
}

function validateExperience() {
    var experience = getValue("experience");

    if (experience === "") {
        return showError("experience", "Years of experience cannot be empty");
    }
    var years = Number(experience);
    if (!Number.isInteger(years) || years < 0 || years > 40) {
        return showError("experience", "Experience must be a whole number between 0 and 40");
    }
    return clearError("experience");
}

function validateNid() {
    var nid = getValue("nid");
    var nidPattern = /^([0-9]{10}|[0-9]{13}|[0-9]{17})$/;

    if (nid === "") {
        return showError("nid", "NID number cannot be empty");
    }
    if (!nidPattern.test(nid)) {
        return showError("nid", "NID must be exactly 10, 13 or 17 digits");
    }
    return clearError("nid");
}

function validateEmergencyContact() {
    var emergency = getValue("emergencyContact");
    var phone = getValue("phone");
    var phonePattern = /^01[3-9][0-9]{8}$/;

    if (emergency === "") {
        return showError("emergencyContact", "Emergency contact cannot be empty");
    }
    if (!phonePattern.test(emergency)) {
        return showError("emergencyContact", "Enter a valid 11-digit mobile number");
    }
    if (emergency === phone) {
        return showError("emergencyContact", "Emergency contact must be different from your own phone number");
    }
    return clearError("emergencyContact");
}

function validateWorkArea() {
    var areas = document.getElementsByName("workArea[]");
    var count = 0;

    for (var i = 0; i < areas.length; i++) {
        if (areas[i].checked) {
            count++;
        }
    }
    if (count === 0) {
        return showError("workArea", "Select at least one work area");
    }
    return clearError("workArea");
}

function validateAddress() {
    var address = getValue("address");

    if (address === "") {
        return showError("address", "Address cannot be empty");
    }
    if (address.length < 10) {
        return showError("address", "Address must be at least 10 characters long");
    }
    return clearError("address");
}

var validators = [
    validateName,
    validateEmail,
    validatePhone,
    validatePassword,
    validateConfirmPassword,
    validateStaffId,
    validateDesignation,
    validateShift,
    validateJoiningDate,
    validateExperience,
    validateNid,
    validateEmergencyContact,
    validateWorkArea,
    validateAddress
];

form.addEventListener("submit", function (event) {
    event.preventDefault();

    var allValid = true;
    for (var i = 0; i < validators.length; i++) {
        if (!validators[i]()) {
            allValid = false;
        }
    }

    if (!allValid) {
        resultBox.className = "result-box error-box";
        resultBox.innerHTML = "Registration failed! Please correct the errors shown above.";
        return;
    }

    resultBox.className = "result-box success-box";
    resultBox.innerHTML = "Registration Successful!";

    setTimeout(function () {
        form.submit();
    }, 1000);
});

var liveFields = [
    ["fullName", validateName],
    ["email", validateEmail],
    ["phone", validatePhone],
    ["password", validatePassword],
    ["confirmPassword", validateConfirmPassword],
    ["staffId", validateStaffId],
    ["joiningDate", validateJoiningDate],
    ["experience", validateExperience],
    ["nid", validateNid],
    ["emergencyContact", validateEmergencyContact],
    ["address", validateAddress]
];

for (var i = 0; i < liveFields.length; i++) {
    document.getElementById(liveFields[i][0]).addEventListener("blur", liveFields[i][1]);
}

document.getElementById("designation").addEventListener("change", validateDesignation);

var shiftInputs = document.getElementsByName("shift");
for (var s = 0; s < shiftInputs.length; s++) {
    shiftInputs[s].addEventListener("change", validateShift);
}

var areaInputs = document.getElementsByName("workArea[]");
for (var a = 0; a < areaInputs.length; a++) {
    areaInputs[a].addEventListener("change", validateWorkArea);
}

document.getElementById("showPassword").addEventListener("click", function () {
    var type = this.checked ? "text" : "password";
    document.getElementById("password").type = type;
    document.getElementById("confirmPassword").type = type;
});

form.addEventListener("reset", function () {
    var errors = document.getElementsByClassName("error");
    for (var e = 0; e < errors.length; e++) {
        errors[e].innerHTML = "";
    }
    resultBox.className = "result-box";
    resultBox.innerHTML = "";
});
