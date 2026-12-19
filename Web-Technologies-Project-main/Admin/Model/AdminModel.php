<?php
class AdminModel
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->initSampleData();
    }

    private function initSampleData()
    {
        if (!isset($_SESSION['animals'])) {
            $_SESSION['animals'] = [
                [
                    "animalid"    => "AN101",
                    "animalname"  => "Bella",
                    "species"     => "Dog",
                    "breed"       => "Labrador",
                    "gender"      => "Female",
                    "age"         => "3",
                    "rescue_date" => "2026-10-12",
                    "health"      => "Healthy",
                    "adoption"    => "Available",
                    "description" => "Friendly rescued dog ready for adoption"
                ],
                [
                    "animalid"    => "AN102",
                    "animalname"  => "Milo",
                    "species"     => "Cat",
                    "breed"       => "Persian",
                    "gender"      => "Male",
                    "age"         => "2",
                    "rescue_date" => "2026-11-05",
                    "health"      => "Under Treatment",
                    "adoption"    => "Not Available",
                    "description" => "Recovering well under vet care"
                ]
            ];
        }

        if (!isset($_SESSION['users'])) {
            $_SESSION['users'] = [
                [
                    "userid"   => "U101",
                    "fullname" => "Rahim Ahmed",
                    "usertype" => "Staff",
                    "email"    => "rahim@shelter.com",
                    "phone"    => "01711111111",
                    "status"   => "Active"
                ],
                [
                    "userid"   => "U102",
                    "fullname" => "Karim Hasan",
                    "usertype" => "Volunteer",
                    "email"    => "karim@shelter.com",
                    "phone"    => "01822222222",
                    "status"   => "Active"
                ]
            ];
        }

        if (!isset($_SESSION['reports'])) {
            $_SESSION['reports'] = [];
        }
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

    // ---------- CRUD: ANIMALS ----------
    public function getAnimals(): array { return array_values($_SESSION['animals']); }

    public function saveAnimal(array $data, string $editId = ""): void
    {
        if ($editId !== "") {
            foreach ($_SESSION['animals'] as &$row) {
                if ($row['animalid'] === $editId) {
                    $row = $data;
                    return;
                }
            }
        }
        $_SESSION['animals'][] = $data;
    }

    public function deleteAnimal(string $id): bool
    {
        $before = count($_SESSION['animals']);
        $_SESSION['animals'] = array_values(array_filter($_SESSION['animals'], fn($r) => $r['animalid'] !== $id));
        return count($_SESSION['animals']) < $before;
    }

    // ---------- CRUD: USERS ----------
    public function getUsers(): array { return array_values($_SESSION['users']); }

    public function saveUser(array $data, string $editId = ""): void
    {
        if ($editId !== "") {
            foreach ($_SESSION['users'] as &$row) {
                if ($row['userid'] === $editId) {
                    $data['userid'] = $editId;
                    $row = $data;
                    return;
                }
            }
        }
        $data['userid'] = 'U' . rand(200, 999);
        $_SESSION['users'][] = $data;
    }

    public function deleteUser(string $id): bool
    {
        $before = count($_SESSION['users']);
        $_SESSION['users'] = array_values(array_filter($_SESSION['users'], fn($r) => $r['userid'] !== $id));
        return count($_SESSION['users']) < $before;
    }

    // ---------- CRUD: REPORTS ----------
    public function getReports(): array { return array_values($_SESSION['reports']); }

    public function addReport(array $filter): array
    {
        $count = count($_SESSION['animals']);
        if ($filter['report_type'] === 'User Report') {
            $count = count($_SESSION['users']);
        }
        $report = [
            "report_id"   => "R" . rand(100, 999),
            "report_type" => $filter['report_type'],
            "total_count" => $count,
            "generated_on" => date("Y-m-d H:i")
        ];
        $_SESSION['reports'][] = $report;
        return $report;
    }

    public function deleteReport(string $id): bool
    {
        $before = count($_SESSION['reports']);
        $_SESSION['reports'] = array_values(array_filter($_SESSION['reports'], fn($r) => $r['report_id'] !== $id));
        return count($_SESSION['reports']) < $before;
    }

    public function getSummaryCounts(): array
    {
        $animals = $_SESSION['animals'];
        return [
            "total"     => count($animals),
            "adopted"   => count(array_filter($animals, fn($a) => $a['adoption'] === 'Adopted')),
            "treatment" => count(array_filter($animals, fn($a) => $a['health'] === 'Under Treatment')),
            "available" => count(array_filter($animals, fn($a) => $a['adoption'] !== 'Adopted'))
        ];
    }

    // ---------- YOUR EXACT VALIDATIONS ----------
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
}
?>