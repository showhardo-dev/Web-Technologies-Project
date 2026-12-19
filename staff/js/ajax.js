function sendRequest(url, method, data, callback) {
    var options = { method: method };

    if (method === "POST") {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify(data);
    } else {
        url += "?" + new URLSearchParams(data).toString();
    }

    fetch(url, options)
        .then(function (response) {
            return response.json();
        })
        .then(function (result) {
            callback(result);
        })
        .catch(function () {
            callback({ success: false, message: "Request failed. Please try again" });
        });
}

function escapeHtml(text) {
    var div = document.createElement("div");
    div.appendChild(document.createTextNode(text === null || text === undefined ? "" : text));
    return div.innerHTML;
}

function showMessage(message, success) {
    var box = document.getElementById("message");
    box.className = success ? "result-box success-box" : "result-box error-box";
    box.innerHTML = escapeHtml(message);
    window.scrollTo(0, 0);
}

function setError(id, message) {
    document.getElementById("err-" + id).innerHTML = message;
    return message === "";
}

function getValue(id) {
    return document.getElementById(id).value.trim();
}

function pill(status) {
    var colors = {
        "Available": "pill-green",
        "Approved": "pill-green",
        "Stable": "pill-green",
        "Healthy": "pill-green",
        "Pending": "pill-orange",
        "Under Care": "pill-orange",
        "Recovering": "pill-orange",
        "Needs Care": "pill-red",
        "Rejected": "pill-red",
        "Injured": "pill-red",
        "Under Treatment": "pill-orange",
        "Adopted": "pill-blue"
    };
    var cssClass = colors[status] ? colors[status] : "";
    return '<span class="pill ' + cssClass + '">' + escapeHtml(status) + "</span>";
}

function todayString() {
    var now = new Date();
    var month = String(now.getMonth() + 1);
    var day = String(now.getDate());

    if (month.length < 2) { month = "0" + month; }
    if (day.length < 2) { day = "0" + day; }

    return now.getFullYear() + "-" + month + "-" + day;
}
