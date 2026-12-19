var apiUrl = "../controllers/RequestController.php";
var tableBody = document.getElementById("requestTableBody");

function loadRequests() {
    var data = {
        action: "list",
        keyword: getValue("keyword"),
        status: document.getElementById("filterStatus").value
    };

    sendRequest(apiUrl, "GET", data, function (result) {
        var html = "";

        if (!result.success) {
            tableBody.innerHTML = '<tr><td colspan="9">' + escapeHtml(result.message) + "</td></tr>";
            return;
        }

        if (result.data.length === 0) {
            html = '<tr><td colspan="9">No adoption requests found</td></tr>';
        }

        result.data.forEach(function (request) {
            var id = escapeHtml(request.request_id);
            var actions = "";

            if (request.status !== "Approved") {
                actions += '<button class="btn btn-small btn-success" data-action="status" data-status="Approved" data-id="' + id + '">Approve</button> ';
            }
            if (request.status !== "Rejected") {
                actions += '<button class="btn btn-small btn-danger" data-action="status" data-status="Rejected" data-id="' + id + '">Reject</button> ';
            }
            if (request.status !== "Pending") {
                actions += '<button class="btn btn-small btn-secondary" data-action="status" data-status="Pending" data-id="' + id + '">Set Pending</button> ';
            }
            if (request.status !== "Approved") {
                actions += '<button class="btn btn-small btn-danger" data-action="delete" data-id="' + id + '">Delete</button>';
            }

            html += "<tr>" +
                "<td>" + id + "</td>" +
                "<td>" + escapeHtml(request.adopter_name) + "</td>" +
                "<td>" + escapeHtml(request.adopter_email) + "<br>" + escapeHtml(request.adopter_phone) + "</td>" +
                "<td>" + escapeHtml(request.animal_id + " - " + request.animal_name) + "</td>" +
                "<td>" + escapeHtml(request.housing_type) + "</td>" +
                "<td>" + escapeHtml(request.adoption_reason) + "</td>" +
                "<td>" + escapeHtml(request.created_at) + "</td>" +
                "<td>" + pill(request.status) + "</td>" +
                "<td>" + actions + "</td>" +
                "</tr>";
        });

        tableBody.innerHTML = html;
    });
}

tableBody.addEventListener("click", function (event) {
    var button = event.target.closest("button");

    if (button === null) {
        return;
    }

    var id = button.getAttribute("data-id");

    if (button.getAttribute("data-action") === "delete") {
        if (!confirm("Are you sure you want to delete this request?")) {
            return;
        }

        sendRequest(apiUrl, "POST", { action: "delete", id: id }, function (result) {
            showMessage(result.message, result.success);
            loadRequests();
        });
        return;
    }

    var data = { action: "set_status", id: id, status: button.getAttribute("data-status") };

    sendRequest(apiUrl, "POST", data, function (result) {
        showMessage(result.message, result.success);
        loadRequests();
    });
});

document.getElementById("keyword").addEventListener("input", loadRequests);
document.getElementById("filterStatus").addEventListener("change", loadRequests);

loadRequests();
