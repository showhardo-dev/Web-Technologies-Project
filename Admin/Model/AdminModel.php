<?php
class AdminModel
{
    public function sanitize($data)
    {
        return trim($data ?? "");
    }

    //validate date using checkdate()
    private function isValidDate($dateStr)
    {
        if (empty($dateStr) || strpos($dateStr, "-") === false) {
            return false;
        }
        $parts = explode("-", $dateStr);
        if (count($parts) !== 3) {
            return false;
        }
        return checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]);
    }


    public function validateUserForm($postData)
    {
        $errors = [
            "fullname" => "",
            "usertype" => "",
            "email"    => "",
            "phone"    => "",
            "password" => "",
            "status"   => ""
        ];

        $fullname = $this->sanitize($postData["fullname"] ?? "");
        $usertype = $this->sanitize($postData["usertype"] ?? "");
        $email    = $this->sanitize($postData["email"] ?? "");
        $phone    = $this->sanitize($postData["phone"] ?? "");
        $password = $postData["password"] ?? "";
        $status   = $this->sanitize($postData["status"] ?? "");

        // Full Name validation
        if (empty($fullname)) {
            $errors["fullname"] = "Full name is required.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
            $errors["fullname"] = "Only letters and spaces are allowed.";
        }

        // User Type validation
        $validUserTypes = ["Admin", "Staff", "Volunteer", "Public User"];
        if (empty($usertype)) {
            $errors["usertype"] = "User type must be selected.";
        } elseif (!in_array($usertype, $validUserTypes)) {
            $errors["usertype"] = "Invalid user type selected.";
        }

        // Email validation
        if (empty($email)) {
            $errors["email"] = "Email address is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format.";
        }

        // Phone validation
        if (empty($phone)) {
            $errors["phone"] = "Phone number is required.";
        } elseif (!ctype_digit($phone) || strlen($phone) !== 11 || !str_starts_with($phone, "01")) {
            $errors["phone"] = "Phone must be 11 digits starting with 01.";
        }

        // Password validation
        if (empty($password)) {
            $errors["password"] = "Password is required.";
        } elseif (strlen($password) < 8) {
            $errors["password"] = "Password must be at least 8 characters long.";
        } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
            $errors["password"] = "Password needs at least 1 uppercase letter and 1 number.";
        }

        // Status validation
        $validStatuses = ["Active", "Inactive"];
        if (!in_array($status, $validStatuses)) {
            $errors["status"] = "Invalid account status.";
        }

        return [
            "isValid" => empty(array_filter($errors)),
            "errors"  => $errors,
            "data"    => compact("fullname", "usertype", "email", "phone", "status")
        ];
    }

    public function validateAnimalForm($postData)
    {
        $errors = [
            "animalid"    => "",
            "age"         => "",
            "animalname"  => "",
            "rescue_date" => "",
            "species"     => "",
            "health"      => "",
            "breed"       => "",
            "adoption"    => "",
            "gender"      => "",
            "description" => ""
        ];

        $animalid    = $this->sanitize($postData["animalid"] ?? "");
        $age         = $this->sanitize($postData["age"] ?? "");
        $animalname  = $this->sanitize($postData["animalname"] ?? "");
        $rescue_date = $this->sanitize($postData["rescue_date"] ?? "");
        $species     = $this->sanitize($postData["species"] ?? "");
        $health      = $this->sanitize($postData["health"] ?? "");
        $breed       = $this->sanitize($postData["breed"] ?? "");
        $adoption    = $this->sanitize($postData["adoption"] ?? "");
        $gender      = $this->sanitize($postData["gender"] ?? "");
        $description = $this->sanitize($postData["description"] ?? "");

        // Animal ID
        if (empty($animalid)) {
            $errors["animalid"] = "Animal ID is required.";
        } elseif (!ctype_alnum($animalid) || strlen($animalid) < 3) {
            $errors["animalid"] = "Animal ID must be alphanumeric (min 3 chars).";
        }

        // Age
        if ($age === "") {
            $errors["age"] = "Age is required.";
        } elseif (filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 50]]) === false) {
            $errors["age"] = "Age must be a valid integer between 0 and 50.";
        }

        // Animal Name
        if (empty($animalname)) {
            $errors["animalname"] = "Animal name is required.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $animalname)) {
            $errors["animalname"] = "Only letters and spaces allowed.";
        }

        // Rescue Date
        if (empty($rescue_date)) {
            $errors["rescue_date"] = "Arrival date is required.";
        } elseif (!$this->isValidDate($rescue_date)) {
            $errors["rescue_date"] = "Invalid calendar date.";
        }

        // Species
        if (empty($species) || !in_array($species, ["Dog", "Cat", "Bird", "Other"])) {
            $errors["species"] = "Please select a valid species.";
        }

        // Health Status
        if (empty($health) || !in_array($health, ["Healthy", "Needs Care", "Under Treatment"])) {
            $errors["health"] = "Please select a valid health status.";
        }

        // Breed
        if (empty($breed)) {
            $errors["breed"] = "Breed is required.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $breed)) {
            $errors["breed"] = "Breed must contain only letters and spaces.";
        }

        // Adoption Status
        if (!in_array($adoption, ["Available", "Adopted", "Not Available"])) {
            $errors["adoption"] = "Invalid adoption status.";
        }

        // Gender
        if (empty($gender) || !in_array($gender, ["Male", "Female"])) {
            $errors["gender"] = "Please select Male or Female.";
        }

        // Description
        if (empty($description)) {
            $errors["description"] = "Description is required.";
        } elseif (str_word_count($description) < 3) {
            $errors["description"] = "Description must contain at least 3 words.";
        }

        return [
            "isValid" => empty(array_filter($errors)),
            "errors"  => $errors,
            "data"    => compact("animalid", "age", "animalname", "rescue_date", "species", "health", "breed", "adoption", "gender", "description")
        ];
    }

    public function validateReportFilter($postData)
    {
        $errors = [
            "report_type" => "",
            "start_date"  => "",
            "end_date"    => "",
            "status"      => ""
        ];

        $report_type = $this->sanitize($postData["report_type"] ?? "");
        $start_date  = $this->sanitize($postData["start_date"] ?? "");
        $end_date    = $this->sanitize($postData["end_date"] ?? "");
        $status      = $this->sanitize($postData["status"] ?? "");

        // Report Type
        $validTypes = ["Animal Report", "User Report", "Adoption Report", "Health Report", "Donation Report"];
        if (!in_array($report_type, $validTypes)) {
            $errors["report_type"] = "Invalid report type.";
        }

        // Start & End Date
        if (empty($start_date)) {
            $errors["start_date"] = "From date is required.";
        } elseif (!$this->isValidDate($start_date)) {
            $errors["start_date"] = "Invalid From date.";
        }

        if (empty($end_date)) {
            $errors["end_date"] = "To date is required.";
        } elseif (!$this->isValidDate($end_date)) {
            $errors["end_date"] = "Invalid To date.";
        }

        if (empty($errors["start_date"]) && empty($errors["end_date"])) {
            if (strcmp($start_date, $end_date) > 0) {
                $errors["end_date"] = "To date cannot be earlier than From date.";
            }
        }

        // Status
        if (!in_array($status, ["All", "Available", "Adopted", "Under Treatment"])) {
            $errors["status"] = "Invalid status filter.";
        }

        return [
            "isValid" => empty(array_filter($errors)),
            "errors"  => $errors,
            "data"    => compact("report_type", "start_date", "end_date", "status")
        ];
    }
}
?>