// AJAX using XMLHttpRequest

function sendRequest(url, data, callback) {

    var xhr = new XMLHttpRequest();

    url += "?" + new URLSearchParams(data).toString();

    xhr.open("GET", url, true);

    xhr.onreadystatechange = function () {

        if (xhr.readyState === 4) {

            if (xhr.status === 200) {

                var result;

                try {
                    result = JSON.parse(xhr.responseText);
                } catch (error) {
                    callback(null);
                    return;
                }

                callback(result);

            } else {
                callback(null);
            }
        }
    };

    xhr.send();
}


var form = document.getElementById("animal-search");
var results = document.getElementById("animal-results");
var statusText = document.getElementById("search-status");

var latest = 0;


function searchAnimals(event) {

    if (event) {
        event.preventDefault();
    }

    var request = ++latest;

    statusText.textContent = "Searching...";

    var data = {
        search: form.elements.search.value,
        type: form.elements.type.value
    };

    sendRequest(
        "../controllers/animal_search.php",
        data,

        function (animals) {

            if (request !== latest) {
                return;
            }

            if (!Array.isArray(animals)) {
                statusText.textContent =
                    "Search failed. Please try again.";
                return;
            }

            results.replaceChildren();

            for (var a of animals) {

                var card = document.createElement("div");
                card.className = "animal-card";

                var img = document.createElement("img");
                img.src = a.image_url;
                img.alt = a.animal_name;
                card.append(img);

                var content = document.createElement("div");
                content.className = "animal-card-content";

                var h = document.createElement("h3");
                h.textContent = a.animal_name;
                content.append(h);

                var fields = {
                    animal_id: "Animal ID",
                    animal_type: "Type",
                    breed: "Breed",
                    age: "Age",
                    gender: "Gender",
                    health: "Health",
                    temperament: "Temperament",
                    status: "Status"
                };

                for (var key in fields) {

                    var p = document.createElement("p");

                    var strong = document.createElement("strong");
                    strong.textContent = fields[key] + ": ";

                    p.append(strong);
                    p.append(document.createTextNode(a[key]));

                    content.append(p);
                }

                var link = document.createElement("a");
                link.className = "action-btn";

                link.href = "adoption_request.php?animal=" +
                    encodeURIComponent(a.animal_id);

                link.textContent = "Adopt Now";

                content.append(link);
                card.append(content);
                results.append(card);
            }

            statusText.textContent = animals.length
                ? animals.length + " animal(s) found."
                : "No animals found.";
        }
    );
}


form.addEventListener("submit", searchAnimals);

form.elements.type.addEventListener(
    "change",
    searchAnimals
);