// Rescue form - validation. Returns true only if there are no errors.
function validateForm() {
    let valid = true;

    // Reporter name
    if (!checkRequired("reporter_name", "Reporter name")) {
        valid = false;
    } else if (!namePattern.test(valueOf("reporter_name"))) {
        setError("reporter_name", "Name should contain only letters");
        valid = false;
    }

    // Reporter ID (optional)
    if (!/^[A-Za-z0-9-]{0,20}$/.test(valueOf("reporter_id"))) {
        setError("reporter_id", "Use only letters, numbers and - (maximum 20)");
        valid = false;
    }

    // Contact number
    if (!checkRequired("reporter_phone", "Contact number")) {
        valid = false;
    } else if (!phonePattern.test(valueOf("reporter_phone"))) {
        setError("reporter_phone", "Enter 11 digits only, like 017XXXXXXXX");
        valid = false;
    }

    // Rescue details
    if (!checkRequired("rescue_type", "Rescue type")) {
        valid = false;
    }
    if (!checkRequired("location", "Location")) {
        valid = false;
    }
    if (!checkRequired("rescue_date", "Rescue date")) {
        valid = false;
    }
    if (!checkRequired("rescue_time", "Rescue time")) {
        valid = false;
    }

    return valid;
}
