var apiUrl = "../controllers/AnimalController.php";
var animalForm = document.getElementById("animalForm");
var tableBody = document.getElementById("animalTableBody");

function validateAnimalName() {
    var value = getValue("animalName");

    if (value === "") {
        return setError("animalName", "Animal name cannot be empty");
    }
    if (!/^[A-Za-z ]+$/.test(value)) {
        return setError("animalName", "Animal name should contain only letters");
    }
    return setError("animalName", "");
}

function validateBreed() {
    if (getValue("breed") === "") {
        return setError("breed", "Breed cannot be empty");
    }
    return setError("breed", "");
}

function validateAge() {
    var value = getValue("ageValue");

    if (value === "") {
        return setError("ageValue", "Age cannot be empty");
    }
    if (!/^[0-9]+$/.test(value) || Number(value) > 30) {
        return setError("ageValue", "Age must be a whole number between 0 and 30");
    }
    return setError("ageValue", "");
}

function validateImageUrl() {
    var value = getValue("imageUrl");

    if (value !== "" && !/^https?:\/\/\S+$/.test(value)) {
        return setError("imageUrl", "Image URL must start with http:// or https://");
    }
    return setError("imageUrl", "");
}

function loadAnimals() {
    var data = {
        action: "list",
        keyword: getValue("keyword"),
        type: document.getElementById("filterType").value,
        status: document.getElementById("filterStatus").value
    };

    sendRequest(apiUrl, "GET", data, function (result) {
        var html = "";

        if (!result.success) {
            tableBody.innerHTML = '<tr><td colspan="9">' + escapeHtml(result.message) + "</td></tr>";
            return;
        }

        if (result.data.length === 0) {
            html = '<tr><td colspan="9">No animals found</td></tr>';
        }

        result.data.forEach(function (animal) {
            html += "<tr>" +
                "<td>" + escapeHtml(animal.animal_id) + "</td>" +
                "<td>" + escapeHtml(animal.animal_name) + "</td>" +
                "<td>" + escapeHtml(animal.animal_type) + "</td>" +
                "<td>" + escapeHtml(animal.breed) + "</td>" +
                "<td>" + escapeHtml(animal.age) + "</td>" +
                "<td>" + escapeHtml(animal.gender) + "</td>" +
                "<td>" + pill(animal.health) + "</td>" +
                "<td>" + pill(animal.status) + "</td>" +
                "<td>" +
                '<button class="btn btn-small" data-action="edit" data-id="' + escapeHtml(animal.animal_id) + '">Edit</button> ' +
                '<button class="btn btn-small btn-danger" data-action="delete" data-id="' + escapeHtml(animal.animal_id) + '">Delete</button>' +
                "</td>" +
                "</tr>";
        });

        tableBody.innerHTML = html;
    });
}

function resetForm() {
    animalForm.reset();
    document.getElementById("animalId").value = "";
    document.getElementById("formTitle").innerHTML = "Add New Animal";
    document.getElementById("saveButton").innerHTML = "Add Animal";
    setError("animalName", "");
    setError("breed", "");
    setError("ageValue", "");
    setError("imageUrl", "");
}

function editAnimal(id) {
    sendRequest(apiUrl, "GET", { action: "get", id: id }, function (result) {
        if (!result.success) {
            showMessage(result.message, false);
            return;
        }

        var animal = result.data;
        var ageParts = animal.age.split(" ");
        var unit = ageParts[1] && ageParts[1].indexOf("Month") === 0 ? "Months" : "Years";

        resetForm();
        document.getElementById("animalId").value = animal.animal_id;
        document.getElementById("animalName").value = animal.animal_name;
        document.getElementById("animalType").value = animal.animal_type;
        document.getElementById("breed").value = animal.breed;
        document.getElementById("ageValue").value = ageParts[0];
        document.getElementById("ageUnit").value = unit;
        document.getElementById("gender").value = animal.gender;
        document.getElementById("health").value = animal.health;
        document.getElementById("temperament").value = animal.temperament;
        document.getElementById("status").value = animal.status;
        document.getElementById("imageUrl").value = animal.image_url;
        document.getElementById("formTitle").innerHTML = "Edit Animal " + animal.animal_id;
        document.getElementById("saveButton").innerHTML = "Update Animal";
        window.scrollTo(0, 0);
    });
}

function deleteAnimal(id) {
    if (!confirm("Are you sure you want to delete this animal?")) {
        return;
    }

    sendRequest(apiUrl, "POST", { action: "delete", id: id }, function (result) {
        showMessage(result.message, result.success);
        loadAnimals();
    });
}

tableBody.addEventListener("click", function (event) {
    var button = event.target.closest("button");

    if (button === null) {
        return;
    }

    if (button.getAttribute("data-action") === "edit") {
        editAnimal(button.getAttribute("data-id"));
    } else if (button.getAttribute("data-action") === "delete") {
        deleteAnimal(button.getAttribute("data-id"));
    }
});

animalForm.addEventListener("submit", function (event) {
    event.preventDefault();

    var results = [validateAnimalName(), validateBreed(), validateAge(), validateImageUrl()];

    if (results.indexOf(false) !== -1) {
        showMessage("Please correct the errors and try again", false);
        return;
    }

    var id = document.getElementById("animalId").value;
    var data = {
        action: id === "" ? "add" : "update",
        id: id,
        animal_name: getValue("animalName"),
        animal_type: document.getElementById("animalType").value,
        breed: getValue("breed"),
        age_value: getValue("ageValue"),
        age_unit: document.getElementById("ageUnit").value,
        gender: document.getElementById("gender").value,
        health: document.getElementById("health").value,
        temperament: document.getElementById("temperament").value,
        status: document.getElementById("status").value,
        image_url: getValue("imageUrl")
    };

    sendRequest(apiUrl, "POST", data, function (result) {
        showMessage(result.message, result.success);

        if (result.success) {
            resetForm();
            loadAnimals();
        }
    });
});

document.getElementById("cancelButton").addEventListener("click", resetForm);
document.getElementById("keyword").addEventListener("input", loadAnimals);
document.getElementById("filterType").addEventListener("change", loadAnimals);
document.getElementById("filterStatus").addEventListener("change", loadAnimals);
document.getElementById("animalName").addEventListener("change", validateAnimalName);
document.getElementById("breed").addEventListener("change", validateBreed);
document.getElementById("ageValue").addEventListener("change", validateAge);
document.getElementById("imageUrl").addEventListener("change", validateImageUrl);

loadAnimals();
