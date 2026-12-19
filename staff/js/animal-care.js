var apiUrl = "../controllers/CareLogController.php";
var careForm = document.getElementById("careForm");
var tableBody = document.getElementById("careTableBody");

function validateAnimal() {
    if (getValue("animalId") === "") {
        return setError("animalId", "Please select an animal");
    }
    return setError("animalId", "");
}

function validateCareDate() {
    var value = getValue("careDate");

    if (value === "") {
        return setError("careDate", "Care date cannot be empty");
    }
    if (value > todayString()) {
        return setError("careDate", "Care date cannot be in the future");
    }
    return setError("careDate", "");
}

function validateCareNotes() {
    var value = getValue("careNotes");

    if (value === "") {
        return setError("careNotes", "Care notes cannot be empty");
    }
    if (value.length < 5 || value.length > 255) {
        return setError("careNotes", "Care notes must be between 5 and 255 characters");
    }
    return setError("careNotes", "");
}

function loadAnimalOptions() {
    sendRequest(apiUrl, "GET", { action: "options" }, function (result) {
        var html = "";

        if (!result.success) {
            return;
        }

        result.data.forEach(function (animal) {
            html += '<option value="' + escapeHtml(animal.animal_id) + '">' + escapeHtml(animal.animal_id + " - " + animal.animal_name + " (" + animal.animal_type + ")") + "</option>";
        });

        document.getElementById("animalId").innerHTML = '<option value="">-- Select Animal --</option>' + html;
        document.getElementById("filterAnimal").innerHTML = '<option value="">All animals</option>' + html;
    });
}

function loadRecords() {
    var data = {
        action: "list",
        animal_id: document.getElementById("filterAnimal").value,
        care_status: document.getElementById("filterStatus").value
    };

    sendRequest(apiUrl, "GET", data, function (result) {
        var html = "";

        if (!result.success) {
            tableBody.innerHTML = '<tr><td colspan="7">' + escapeHtml(result.message) + "</td></tr>";
            return;
        }

        if (result.data.length === 0) {
            html = '<tr><td colspan="7">No care records found</td></tr>';
        }

        result.data.forEach(function (log) {
            html += "<tr>" +
                "<td>" + escapeHtml(log.id) + "</td>" +
                "<td>" + escapeHtml(log.animal_id + " - " + log.animal_name) + "</td>" +
                "<td>" + pill(log.care_status) + "</td>" +
                "<td>" + escapeHtml(log.care_date) + "</td>" +
                "<td>" + escapeHtml(log.care_notes) + "</td>" +
                "<td>" + escapeHtml(log.staff_name) + "</td>" +
                "<td>" +
                '<button class="btn btn-small" data-action="edit" data-id="' + escapeHtml(log.id) + '">Edit</button> ' +
                '<button class="btn btn-small btn-danger" data-action="delete" data-id="' + escapeHtml(log.id) + '">Delete</button>' +
                "</td>" +
                "</tr>";
        });

        tableBody.innerHTML = html;
    });
}

function resetForm() {
    careForm.reset();
    document.getElementById("recordId").value = "";
    document.getElementById("careDate").value = todayString();
    document.getElementById("formTitle").innerHTML = "Animal Care Record";
    document.getElementById("saveButton").innerHTML = "Submit Record";
    setError("animalId", "");
    setError("careDate", "");
    setError("careNotes", "");
}

function editRecord(id) {
    sendRequest(apiUrl, "GET", { action: "get", id: id }, function (result) {
        if (!result.success) {
            showMessage(result.message, false);
            return;
        }

        resetForm();
        document.getElementById("recordId").value = result.data.id;
        document.getElementById("animalId").value = result.data.animal_id;
        document.getElementById("careStatus").value = result.data.care_status;
        document.getElementById("careDate").value = result.data.care_date;
        document.getElementById("careNotes").value = result.data.care_notes;
        document.getElementById("formTitle").innerHTML = "Edit Care Record";
        document.getElementById("saveButton").innerHTML = "Update Record";
        window.scrollTo(0, 0);
    });
}

function deleteRecord(id) {
    if (!confirm("Are you sure you want to delete this care record?")) {
        return;
    }

    sendRequest(apiUrl, "POST", { action: "delete", id: id }, function (result) {
        showMessage(result.message, result.success);
        loadRecords();
    });
}

tableBody.addEventListener("click", function (event) {
    var button = event.target.closest("button");

    if (button === null) {
        return;
    }

    if (button.getAttribute("data-action") === "edit") {
        editRecord(button.getAttribute("data-id"));
    } else if (button.getAttribute("data-action") === "delete") {
        deleteRecord(button.getAttribute("data-id"));
    }
});

careForm.addEventListener("submit", function (event) {
    event.preventDefault();

    var results = [validateAnimal(), validateCareDate(), validateCareNotes()];

    if (results.indexOf(false) !== -1) {
        showMessage("Please correct the errors and try again", false);
        return;
    }

    var id = document.getElementById("recordId").value;
    var data = {
        action: id === "" ? "add" : "update",
        id: id,
        animal_id: getValue("animalId"),
        care_status: document.getElementById("careStatus").value,
        care_date: getValue("careDate"),
        care_notes: getValue("careNotes")
    };

    sendRequest(apiUrl, "POST", data, function (result) {
        showMessage(result.message, result.success);

        if (result.success) {
            resetForm();
            loadRecords();
        }
    });
});

document.getElementById("cancelButton").addEventListener("click", resetForm);
document.getElementById("filterAnimal").addEventListener("change", loadRecords);
document.getElementById("filterStatus").addEventListener("change", loadRecords);
document.getElementById("animalId").addEventListener("change", validateAnimal);
document.getElementById("careDate").addEventListener("change", validateCareDate);
document.getElementById("careNotes").addEventListener("change", validateCareNotes);

document.getElementById("careDate").value = todayString();
loadAnimalOptions();
loadRecords();
