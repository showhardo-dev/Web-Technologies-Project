// Record table of the Tasks, Rescue and Animal Care pages: AJAX search and delete confirmation.

const searchForm = document.getElementById("searchForm");
const searchStatus = document.getElementById("searchStatus");
const recordTable = document.getElementById("recordTable");
let lastSearch = 0;

// Create a hidden input for the delete form
function hiddenInput(name, value) {
    const input = document.createElement("input");
    input.type = "hidden";
    input.name = name;
    input.value = value;
    return input;
}

// Create the Edit link and Delete form of one record
function createActions(recordId) {
    const page = recordTable.dataset.page;
    const cell = document.createElement("td");

    const editLink = document.createElement("a");
    editLink.href = page + "?edit=" + recordId;
    editLink.textContent = "Edit";

    const deleteForm = document.createElement("form");
    deleteForm.className = "delete-form";
    deleteForm.method = "POST";
    deleteForm.action = page;

    const deleteButton = document.createElement("button");
    deleteButton.type = "submit";
    deleteButton.textContent = "Delete";

    const csrf = document.querySelector("#recordForm input[name='csrf']").value;
    deleteForm.append(hiddenInput("csrf", csrf), hiddenInput("operation", "delete"),
        hiddenInput("record_id", recordId), deleteButton);

    cell.append(editLink, " ", deleteForm);
    return cell;
}

// Replace the table rows with the records received as JSON.
// textContent is used so that user text is never run as HTML.
function showRecords(records) {
    const headings = recordTable.querySelectorAll("th[data-field]");
    const body = recordTable.querySelector("tbody");
    body.innerHTML = "";

    for (const record of records) {
        const row = document.createElement("tr");
        for (const heading of headings) {
            const cell = document.createElement("td");
            cell.textContent = record[heading.dataset.field];
            row.append(cell);
        }
        row.append(createActions(record[recordTable.dataset.id]));
        body.append(row);
    }

    searchStatus.textContent = records.length + " record(s) found";
}

// AJAX: get the matching records as JSON without reloading the page
async function searchRecords() {
    const thisSearch = ++lastSearch;
    searchStatus.textContent = "Searching...";

    try {
        const values = new URLSearchParams(new FormData(searchForm));
        const response = await fetch("../controllers/record_search.php?" + values);

        // The session has ended, so the user must log in again
        if (response.status === 401) {
            window.location.href = "login.php";
            return;
        }
        if (!response.ok) {
            throw new Error("Search failed");
        }

        const records = await response.json();

        // Show only the answer of the newest search
        if (thisSearch === lastSearch) {
            showRecords(records);
        }
    } catch (error) {
        if (thisSearch === lastSearch) {
            searchStatus.textContent = "Search failed. Please try again.";
        }
    }
}

searchForm.addEventListener("submit", function (event) {
    event.preventDefault();
    searchRecords();
});

document.getElementById("filter").addEventListener("change", searchRecords);

// Ask before deleting
recordTable.addEventListener("submit", function (event) {
    if (!confirm("Delete this record?")) {
        event.preventDefault();
    }
});
