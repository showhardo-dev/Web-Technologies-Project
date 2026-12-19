var apiUrl = "../controllers/InventoryController.php";
var itemForm = document.getElementById("itemForm");
var tableBody = document.getElementById("itemTableBody");

function validateItemName() {
    var value = getValue("itemName");

    if (value === "") {
        return setError("itemName", "Item name cannot be empty");
    }
    if (value.length > 100) {
        return setError("itemName", "Item name is too long");
    }
    return setError("itemName", "");
}

function validateQuantity() {
    var value = getValue("quantity");

    if (value === "") {
        return setError("quantity", "Quantity cannot be empty");
    }
    if (!/^[0-9]+$/.test(value)) {
        return setError("quantity", "Quantity must be a whole number zero or more");
    }
    return setError("quantity", "");
}

function validateLocation() {
    if (getValue("storageLocation") === "") {
        return setError("storageLocation", "Storage location cannot be empty");
    }
    return setError("storageLocation", "");
}

function validateNotes() {
    if (getValue("notes").length > 255) {
        return setError("notes", "Notes cannot be longer than 255 characters");
    }
    return setError("notes", "");
}

function loadItems() {
    var data = {
        action: "list",
        keyword: getValue("keyword"),
        category: document.getElementById("filterCategory").value
    };

    sendRequest(apiUrl, "GET", data, function (result) {
        var html = "";

        if (!result.success) {
            tableBody.innerHTML = '<tr><td colspan="7">' + escapeHtml(result.message) + "</td></tr>";
            return;
        }

        if (result.data.length === 0) {
            html = '<tr><td colspan="7">No items found</td></tr>';
        }

        result.data.forEach(function (item) {
            var stock = Number(item.quantity) < 10 ? '<span class="pill pill-red">Low</span>' : '<span class="pill pill-green">OK</span>';

            html += "<tr>" +
                "<td>" + escapeHtml(item.id) + "</td>" +
                "<td>" + escapeHtml(item.item_name) + "</td>" +
                "<td>" + escapeHtml(item.category) + "</td>" +
                "<td>" + escapeHtml(item.quantity) + "</td>" +
                "<td>" + escapeHtml(item.storage_location) + "</td>" +
                "<td>" + stock + "</td>" +
                "<td>" +
                '<button class="btn btn-small" data-action="edit" data-id="' + escapeHtml(item.id) + '">Edit</button> ' +
                '<button class="btn btn-small btn-danger" data-action="delete" data-id="' + escapeHtml(item.id) + '">Delete</button>' +
                "</td>" +
                "</tr>";
        });

        tableBody.innerHTML = html;
    });
}

function resetForm() {
    itemForm.reset();
    document.getElementById("itemId").value = "";
    document.getElementById("formTitle").innerHTML = "Inventory Item Details";
    document.getElementById("saveButton").innerHTML = "Submit Item";
    setError("itemName", "");
    setError("quantity", "");
    setError("storageLocation", "");
    setError("notes", "");
}

function editItem(id) {
    sendRequest(apiUrl, "GET", { action: "get", id: id }, function (result) {
        if (!result.success) {
            showMessage(result.message, false);
            return;
        }

        var item = result.data;
        resetForm();
        document.getElementById("itemId").value = item.id;
        document.getElementById("itemName").value = item.item_name;
        document.getElementById("itemCategory").value = item.category;
        document.getElementById("quantity").value = item.quantity;
        document.getElementById("storageLocation").value = item.storage_location;
        document.getElementById("notes").value = item.notes === null ? "" : item.notes;
        document.getElementById("formTitle").innerHTML = "Edit Inventory Item";
        document.getElementById("saveButton").innerHTML = "Update Item";
        window.scrollTo(0, 0);
    });
}

function deleteItem(id) {
    if (!confirm("Are you sure you want to delete this item?")) {
        return;
    }

    sendRequest(apiUrl, "POST", { action: "delete", id: id }, function (result) {
        showMessage(result.message, result.success);
        loadItems();
    });
}

tableBody.addEventListener("click", function (event) {
    var button = event.target.closest("button");

    if (button === null) {
        return;
    }

    if (button.getAttribute("data-action") === "edit") {
        editItem(button.getAttribute("data-id"));
    } else if (button.getAttribute("data-action") === "delete") {
        deleteItem(button.getAttribute("data-id"));
    }
});

itemForm.addEventListener("submit", function (event) {
    event.preventDefault();

    var results = [validateItemName(), validateQuantity(), validateLocation(), validateNotes()];

    if (results.indexOf(false) !== -1) {
        showMessage("Please correct the errors and try again", false);
        return;
    }

    var id = document.getElementById("itemId").value;
    var data = {
        action: id === "" ? "add" : "update",
        id: id,
        item_name: getValue("itemName"),
        category: document.getElementById("itemCategory").value,
        quantity: getValue("quantity"),
        storage_location: getValue("storageLocation"),
        notes: getValue("notes")
    };

    sendRequest(apiUrl, "POST", data, function (result) {
        showMessage(result.message, result.success);

        if (result.success) {
            resetForm();
            loadItems();
        }
    });
});

document.getElementById("cancelButton").addEventListener("click", resetForm);
document.getElementById("keyword").addEventListener("input", loadItems);
document.getElementById("filterCategory").addEventListener("change", loadItems);
document.getElementById("itemName").addEventListener("change", validateItemName);
document.getElementById("quantity").addEventListener("change", validateQuantity);
document.getElementById("storageLocation").addEventListener("change", validateLocation);
document.getElementById("notes").addEventListener("change", validateNotes);

loadItems();
