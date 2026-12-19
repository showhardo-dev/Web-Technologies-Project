var apiUrl = "../controllers/ProfileController.php";
var profileForm = document.getElementById("profileForm");
var passwordForm = document.getElementById("passwordForm");

function validateName() {
    var value = getValue("fullName");

    if (value === "") {
        return setError("fullName", "Name cannot be empty");
    }
    if (!/^[A-Za-z ]+$/.test(value)) {
        return setError("fullName", "Name should contain only letters");
    }
    return setError("fullName", "");
}

function validatePhone() {
    var value = getValue("phone");

    if (value === "") {
        return setError("phone", "Phone number cannot be empty");
    }
    if (!/^01[3-9][0-9]{8}$/.test(value)) {
        return setError("phone", "Phone must be 11 digits and start with 013-019 (e.g. 017XXXXXXXX)");
    }
    return setError("phone", "");
}

function validateExperience() {
    var value = getValue("experience");

    if (value === "") {
        return setError("experience", "Years of experience cannot be empty");
    }
    if (!/^[0-9]+$/.test(value) || Number(value) > 40) {
        return setError("experience", "Experience must be a whole number between 0 and 40");
    }
    return setError("experience", "");
}

function validateEmergency() {
    var value = getValue("emergencyContact");

    if (value === "") {
        return setError("emergencyContact", "Emergency contact cannot be empty");
    }
    if (!/^01[3-9][0-9]{8}$/.test(value)) {
        return setError("emergencyContact", "Enter a valid 11-digit mobile number");
    }
    if (value === getValue("phone")) {
        return setError("emergencyContact", "Emergency contact must be different from your own phone number");
    }
    return setError("emergencyContact", "");
}

function selectedAreas() {
    var boxes = document.getElementsByName("workArea");
    var areas = [];

    for (var i = 0; i < boxes.length; i++) {
        if (boxes[i].checked) {
            areas.push(boxes[i].value);
        }
    }

    return areas;
}

function validateAreas() {
    if (selectedAreas().length === 0) {
        return setError("workArea", "Select at least one work area");
    }
    return setError("workArea", "");
}

function validateAddress() {
    var value = getValue("address");

    if (value === "") {
        return setError("address", "Address cannot be empty");
    }
    if (value.length < 10) {
        return setError("address", "Address must be at least 10 characters long");
    }
    return setError("address", "");
}

function loadProfile() {
    sendRequest(apiUrl, "GET", { action: "get" }, function (result) {
        if (!result.success) {
            showMessage(result.message, false);
            return;
        }

        var staff = result.data;
        var areas = staff.work_areas.split(",");
        var boxes = document.getElementsByName("workArea");

        document.getElementById("profileInfo").innerHTML = "Staff ID: " + escapeHtml(staff.staff_code) + " | Email: " + escapeHtml(staff.email) + " | Joined: " + escapeHtml(staff.joining_date);
        document.getElementById("fullName").value = staff.full_name;
        document.getElementById("phone").value = staff.phone;
        document.getElementById("designation").value = staff.designation;
        document.getElementById("shift").value = staff.shift;
        document.getElementById("experience").value = staff.experience;
        document.getElementById("emergencyContact").value = staff.emergency_contact;
        document.getElementById("address").value = staff.address;

        for (var i = 0; i < boxes.length; i++) {
            boxes[i].checked = areas.indexOf(boxes[i].value) !== -1;
        }
    });
}

profileForm.addEventListener("submit", function (event) {
    event.preventDefault();

    var results = [validateName(), validatePhone(), validateExperience(), validateEmergency(), validateAreas(), validateAddress()];

    if (results.indexOf(false) !== -1) {
        showMessage("Please correct the errors and try again", false);
        return;
    }

    var data = {
        action: "update",
        full_name: getValue("fullName"),
        phone: getValue("phone"),
        designation: document.getElementById("designation").value,
        shift: document.getElementById("shift").value,
        experience: getValue("experience"),
        emergency_contact: getValue("emergencyContact"),
        workArea: selectedAreas(),
        address: getValue("address")
    };

    sendRequest(apiUrl, "POST", data, function (result) {
        showMessage(result.message, result.success);
    });
});

passwordForm.addEventListener("submit", function (event) {
    event.preventDefault();

    var current = document.getElementById("currentPassword").value;
    var fresh = document.getElementById("newPassword").value;
    var confirmValue = document.getElementById("confirmPassword").value;
    var ok = true;

    ok = setError("currentPassword", current === "" ? "Current password cannot be empty" : "") && ok;

    if (fresh === "") {
        ok = setError("newPassword", "New password cannot be empty") && ok;
    } else if (fresh.length < 6) {
        ok = setError("newPassword", "Password must contain at least 6 characters") && ok;
    } else if (!/[0-9]/.test(fresh)) {
        ok = setError("newPassword", "Password is too weak (add at least one number)") && ok;
    } else {
        setError("newPassword", "");
    }

    if (confirmValue === "") {
        ok = setError("confirmPassword", "Please confirm your password") && ok;
    } else if (fresh !== confirmValue) {
        ok = setError("confirmPassword", "Passwords do not match") && ok;
    } else {
        setError("confirmPassword", "");
    }

    if (!ok) {
        showMessage("Please correct the errors and try again", false);
        return;
    }

    var data = { action: "change_password", current_password: current, new_password: fresh, confirm_password: confirmValue };

    sendRequest(apiUrl, "POST", data, function (result) {
        showMessage(result.message, result.success);

        if (result.success) {
            passwordForm.reset();
        }
    });
});

document.getElementById("fullName").addEventListener("change", validateName);
document.getElementById("phone").addEventListener("change", validatePhone);
document.getElementById("experience").addEventListener("change", validateExperience);
document.getElementById("emergencyContact").addEventListener("change", validateEmergency);
document.getElementById("address").addEventListener("change", validateAddress);

var areaBoxes = document.getElementsByName("workArea");
for (var a = 0; a < areaBoxes.length; a++) {
    areaBoxes[a].addEventListener("change", validateAreas);
}

loadProfile();
