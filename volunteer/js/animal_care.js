// Animal care form - validation and animal lookup (AJAX).

// Returns true only if there are no errors.
function validateForm() {
    let valid = true;

    if (!checkRequired("animal_id", "Animal ID")) {
        valid = false;
    }

    // Care date
    if (!checkRequired("care_date", "Care date")) {
        valid = false;
    } else if (valueOf("care_date") > today) {
        setError("care_date", "Care date cannot be in the future");
        valid = false;
    }

    if (!checkRequired("food_provided", "Food provided")) {
        valid = false;
    }

    // Care notes
    if (!checkRequired("care_notes", "Care notes")) {
        valid = false;
    } else if (valueOf("care_notes").length > 1000) {
        setError("care_notes", "Care notes are too long (maximum 1000 characters)");
        valid = false;
    }

    // Behavior details (optional)
    if (valueOf("behavior_details").length > 1000) {
        setError("behavior_details", "Behavior details are too long (maximum 1000 characters)");
        valid = false;
    }

    return valid;
}

// AJAX: when the Animal ID changes, get the animal's name and type as JSON.
async function findAnimal() {
    const animalId = valueOf("animal_id");
    const nameBox = document.getElementById("animal_name");
    const typeBox = document.getElementById("animal_type");
    nameBox.value = "";
    typeBox.value = "";

    if (animalId === "") {
        return;
    }

    try {
        const response = await fetch("../controllers/animal_lookup.php?animal_id=" + encodeURIComponent(animalId));
        const animal = await response.json();

        // Ignore an old answer if the user has already typed another ID
        if (animalId !== valueOf("animal_id")) {
            return;
        }

        if (response.ok) {
            nameBox.value = animal.animal_name;
            typeBox.value = animal.animal_type;
        } else {
            setError("animal_id", animal.error);
        }
    } catch (error) {
        setError("animal_id", "Could not check the Animal ID. Please try again.");
    }
}

document.getElementById("animal_id").addEventListener("change", findAnimal);
