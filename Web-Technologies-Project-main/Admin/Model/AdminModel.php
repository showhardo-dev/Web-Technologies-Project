<?php
// Admin/Model/AdminModel.php

class AdminModel
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "animal_shelter_management_system";
    private $conn;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection Failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function sanitize($data)
    {
        return trim($data ?? "");
    }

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

    // ---------- 1-5. CRUD: ANIMALS (public_animals) ----------
    public function getAnimals(string $keyword = ""): array
    {
        if ($keyword !== "") {
            $like = "%" . $keyword . "%";
            $sql = "SELECT * FROM public_animals 
                    WHERE animal_id LIKE ? OR animal_name LIKE ? OR animal_type LIKE ? OR breed LIKE ? OR status LIKE ?";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return [];
            $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
            $stmt->execute();
            $res = $stmt->get_result();
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            $res = $this->conn->query("SELECT * FROM public_animals ORDER BY animal_id DESC");
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        }

        // Map DB columns to view/JS keys so your existing UI works without breaking
        $result = [];
        foreach ($rows as $r) {
            $result[] = [
                "animalid"    => $r["animal_id"],
                "animalname"  => $r["animal_name"],
                "species"     => $r["animal_type"],
                "breed"       => $r["breed"],
                "gender"      => $r["gender"],
                "age"         => $r["age"],
                "rescue_date" => date("Y-m-d"),
                "health"      => $r["health"],
                "adoption"    => $r["status"],
                "description" => $r["temperament"]
            ];
        }
        return $result;
    }

    public function saveAnimal(array $data, string $editId = "")
    {
        $animal_id   = $data["animalid"];
        $animal_name = $data["animalname"];
        $animal_type = $data["species"];
        $breed       = $data["breed"];
        $age         = (string)$data["age"] . (is_numeric($data["age"]) ? " Years" : "");
        $gender      = $data["gender"];
        $health      = $data["health"];
        $temperament = $data["description"] ?: "Friendly";
        $status      = $data["adoption"] ?: "Available";
        $image_url   = "https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=700&q=80";

        if ($editId !== "") {
            $sql = "UPDATE public_animals 
                    SET animal_name=?, animal_type=?, breed=?, age=?, gender=?, health=?, temperament=?, status=? 
                    WHERE animal_id=?";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return false;
            $stmt->bind_param("sssssssss", $animal_name, $animal_type, $breed, $age, $gender, $health, $temperament, $status, $editId);
            return $stmt->execute();
        } else {
            // Check duplicate animal_id
            $check = $this->conn->prepare("SELECT animal_id FROM public_animals WHERE animal_id = ?");
            $check->bind_param("s", $animal_id);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                return "duplicate";
            }

            $sql = "INSERT INTO public_animals (animal_id, animal_name, animal_type, breed, age, gender, health, temperament, status, image_url) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return false;
            $stmt->bind_param("ssssssssss", $animal_id, $animal_name, $animal_type, $breed, $age, $gender, $health, $temperament, $status, $image_url);
            return $stmt->execute();
        }
    }

    public function deleteAnimal(string $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM public_animals WHERE animal_id = ?");
        if (!$stmt) return false;
        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }

    // ---------- 6. CRUD: USERS (public_users) ----------
    public function getUsers(string $keyword = ""): array
    {
        if ($keyword !== "") {
            $like = "%" . $keyword . "%";
            $sql = "SELECT * FROM public_users 
                    WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR user_type LIKE ? 
                    ORDER BY user_id DESC";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return [];
            $stmt->bind_param("ssss", $like, $like, $like, $like);
            $stmt->execute();
            $res = $stmt->get_result();
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            $res = $this->conn->query("SELECT * FROM public_users ORDER BY user_id DESC");
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        }

        $result = [];
        foreach ($rows as $r) {
            $result[] = [
                "userid"   => (string)$r["user_id"],
                "fullname" => $r["full_name"],
                "email"    => $r["email"],
                "usertype" => $r["user_type"],
                "phone"    => $r["phone"],
                "status"   => "Active"
            ];
        }
        return $result;
    }

    public function saveUser(array $data, string $editId = "", string $rawPassword = "")
    {
        $full_name = $data["fullname"];
        $user_type = $data["usertype"];
        $email     = $data["email"];
        $phone     = $data["phone"];

        if ($editId !== "") {
            $uid = (int)$editId;
            if (!empty($rawPassword)) {
                $hashed = password_hash($rawPassword, PASSWORD_DEFAULT);
                $sql = "UPDATE public_users SET full_name=?, user_type=?, email=?, phone=?, password=? WHERE user_id=?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("sssssi", $full_name, $user_type, $email, $phone, $hashed, $uid);
            } else {
                $sql = "UPDATE public_users SET full_name=?, user_type=?, email=?, phone=? WHERE user_id=?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ssssi", $full_name, $user_type, $email, $phone, $uid);
            }
            return $stmt ? $stmt->execute() : false;
        } else {
            // Check duplicate email
            $check = $this->conn->prepare("SELECT user_id FROM public_users WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                return "duplicate";
            }

            $hashed = password_hash($rawPassword ?: "Default123", PASSWORD_DEFAULT);
            $address = "";
            $preferred_animal = "Dog";
            $pet_experience = "No";
            $housing_type = "House";
            $donation_interest = 0;

            $sql = "INSERT INTO public_users (full_name, email, password, phone, address, user_type, preferred_animal, pet_experience, housing_type, donation_interest) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return false;
            $stmt->bind_param("sssssssssi", $full_name, $email, $hashed, $phone, $address, $user_type, $preferred_animal, $pet_experience, $housing_type, $donation_interest);
            return $stmt->execute();
        }
    }

    public function deleteUser(string $id): bool
    {
        $uid = (int)$id;
        $stmt = $this->conn->prepare("DELETE FROM public_users WHERE user_id = ?");
        if (!$stmt) return false;
        $stmt->bind_param("i", $uid);
        return $stmt->execute();
    }

    // ---------- 7-8. ADOPTION REQUESTS ----------
    public function getAdoptionRequests(): array
    {
        $res = $this->conn->query("SELECT * FROM public_adoption_requests ORDER BY request_id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function updateAdoptionStatus(int $requestId, string $status): bool
    {
        $stmt = $this->conn->prepare("UPDATE public_adoption_requests SET status = ? WHERE request_id = ?");
        if (!$stmt) return false;
        $stmt->bind_param("si", $status, $requestId);
        return $stmt->execute();
    }

    // ---------- 9. DONATIONS ----------
    public function getDonations(): array
    {
        $res = $this->conn->query("SELECT * FROM public_donations ORDER BY donation_id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // ---------- 10. REPORTS & SUMMARY ----------
    public function getReports(): array
    {
        if (!isset($_SESSION['reports'])) {
            $_SESSION['reports'] = [];
        }
        return array_values($_SESSION['reports']);
    }

    public function addReport(array $filter): array
    {
        $count = 0;
        if ($filter['report_type'] === 'User Report') {
            $r = $this->conn->query("SELECT COUNT(*) as c FROM public_users");
            $count = $r ? (int)$r->fetch_assoc()['c'] : 0;
        } elseif ($filter['report_type'] === 'Adoption Report') {
            $r = $this->conn->query("SELECT COUNT(*) as c FROM public_adoption_requests");
            $count = $r ? (int)$r->fetch_assoc()['c'] : 0;
        } elseif ($filter['report_type'] === 'Donation Report') {
            $r = $this->conn->query("SELECT COUNT(*) as c FROM public_donations");
            $count = $r ? (int)$r->fetch_assoc()['c'] : 0;
        } else {
            $r = $this->conn->query("SELECT COUNT(*) as c FROM public_animals");
            $count = $r ? (int)$r->fetch_assoc()['c'] : 0;
        }

        $report = [
            "report_id"    => "R" . rand(100, 999),
            "report_type"  => $filter['report_type'],
            "total_count"  => $count,
            "generated_on" => date("Y-m-d H:i")
        ];
        $_SESSION['reports'][] = $report;
        return $report;
    }

    public function deleteReport(string $id): bool
    {
        if (!isset($_SESSION['reports'])) return false;
        $before = count($_SESSION['reports']);
        $_SESSION['reports'] = array_values(array_filter($_SESSION['reports'], fn($r) => $r['report_id'] !== $id));
        return count($_SESSION['reports']) < $before;
    }

    public function getSummaryCounts(): array
    {
        $total = $adopted = $treatment = $available = 0;

        $r = $this->conn->query("SELECT COUNT(*) as c FROM public_animals");
        if ($r) $total = (int)$r->fetch_assoc()['c'];

        $r = $this->conn->query("SELECT COUNT(*) as c FROM public_animals WHERE status = 'Adopted'");
        if ($r) $adopted = (int)$r->fetch_assoc()['c'];

        $r = $this->conn->query("SELECT COUNT(*) as c FROM public_animals WHERE health = 'Under Treatment'");
        if ($r) $treatment = (int)$r->fetch_assoc()['c'];

        $r = $this->conn->query("SELECT COUNT(*) as c FROM public_animals WHERE status != 'Adopted'");
        if ($r) $available = (int)$r->fetch_assoc()['c'];

        return compact("total", "adopted", "treatment", "available");
    }

    // ---------- VALIDATIONS (UNCHANGED) ----------
    public function validateUserForm($postData, $isEdit = false)
    {
        $errors = ["fullname" => "", "usertype" => "", "email" => "", "phone" => "", "password" => "", "status" => ""];

        $fullname = $this->sanitize($postData["fullname"] ?? "");
        $usertype = $this->sanitize($postData["usertype"] ?? "");
        $email    = $this->sanitize($postData["email"] ?? "");
        $phone    = $this->sanitize($postData["phone"] ?? "");
        $password = $postData["password"] ?? "";
        $status   = $this->sanitize($postData["status"] ?? "");

        if (empty($fullname)) {
            $errors["fullname"] = "Full name is required.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
            $errors["fullname"] = "Only letters and spaces are allowed.";
        }

        $validUserTypes = ["Admin", "Staff", "Volunteer", "Public User"];
        if (empty($usertype)) {
            $errors["usertype"] = "User type must be selected.";
        } elseif (!in_array($usertype, $validUserTypes)) {
            $errors["usertype"] = "Invalid user type selected.";
        }

        if (empty($email)) {
            $errors["email"] = "Email address is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format.";
        }

        if (empty($phone)) {
            $errors["phone"] = "Phone number is required.";
        } elseif (!ctype_digit($phone) || strlen($phone) !== 11 || !str_starts_with($phone, "01")) {
            $errors["phone"] = "Phone must be 11 digits starting with 01.";
        }

        if (!$isEdit || !empty($password)) {
            if (empty($password)) {
                $errors["password"] = "Password is required.";
            } elseif (strlen($password) < 8) {
                $errors["password"] = "Password must be at least 8 characters long.";
            } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
                $errors["password"] = "Password needs at least 1 uppercase letter and 1 number.";
            }
        }

        if (!in_array($status, ["Active", "Inactive"])) {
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
        $errors = ["animalid" => "", "age" => "", "animalname" => "", "rescue_date" => "", "species" => "", "health" => "", "breed" => "", "adoption" => "", "gender" => "", "description" => ""];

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

        if (empty($animalid)) {
            $errors["animalid"] = "Animal ID is required.";
        } elseif (!ctype_alnum($animalid) || strlen($animalid) < 3) {
            $errors["animalid"] = "Animal ID must be alphanumeric (min 3 chars).";
        }

        if ($age === "") {
            $errors["age"] = "Age is required.";
        } elseif (filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 50]]) === false) {
            $errors["age"] = "Age must be a valid integer between 0 and 50.";
        }

        if (empty($animalname)) {
            $errors["animalname"] = "Animal name is required.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $animalname)) {
            $errors["animalname"] = "Only letters and spaces allowed.";
        }

        if (empty($rescue_date)) {
            $errors["rescue_date"] = "Arrival date is required.";
        } elseif (!$this->isValidDate($rescue_date)) {
            $errors["rescue_date"] = "Invalid calendar date.";
        }

        if (empty($species) || !in_array($species, ["Dog", "Cat", "Bird", "Other"])) {
            $errors["species"] = "Please select a valid species.";
        }

        if (empty($health) || !in_array($health, ["Healthy", "Needs Care", "Under Treatment"])) {
            $errors["health"] = "Please select a valid health status.";
        }

        if (empty($breed)) {
            $errors["breed"] = "Breed is required.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $breed)) {
            $errors["breed"] = "Breed must contain only letters and spaces.";
        }

        if (!in_array($adoption, ["Available", "Adopted", "Not Available"])) {
            $errors["adoption"] = "Invalid adoption status.";
        }

        if (empty($gender) || !in_array($gender, ["Male", "Female"])) {
            $errors["gender"] = "Please select Male or Female.";
        }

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
        $errors = ["report_type" => "", "start_date" => "", "end_date" => "", "status" => ""];

        $report_type = $this->sanitize($postData["report_type"] ?? "");
        $start_date  = $this->sanitize($postData["start_date"] ?? "");
        $end_date    = $this->sanitize($postData["end_date"] ?? "");
        $status      = $this->sanitize($postData["status"] ?? "");

        $validTypes = ["Animal Report", "User Report", "Adoption Report", "Health Report", "Donation Report"];
        if (!in_array($report_type, $validTypes)) {
            $errors["report_type"] = "Invalid report type.";
        }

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

        if (!in_array($status, ["All", "Available", "Adopted", "Under Treatment"])) {
            $errors["status"] = "Invalid status filter.";
        }

        return [
            "isValid" => empty(array_filter($errors)),
            "errors"  => $errors,
            "data"    => compact("report_type", "start_date", "end_date", "status")
        ];
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>