var labels = {
    animals: "Animals in Shelter",
    available: "Available for Adoption",
    pending_requests: "Pending Requests",
    items: "Inventory Items",
    low_stock: "Low Stock Items",
    care_records: "Care Records"
};

sendRequest("../controllers/DashboardController.php", "GET", {}, function (result) {
    var html = "";
    var box = document.getElementById("statsBox");

    if (!result.success) {
        box.innerHTML = "<p>Could not load statistics.</p>";
        return;
    }

    for (var key in labels) {
        html += '<div class="card stat-card"><h3>' + escapeHtml(result.data[key]) + "</h3><p>" + escapeHtml(labels[key]) + "</p></div>";
    }

    box.innerHTML = html;
});
