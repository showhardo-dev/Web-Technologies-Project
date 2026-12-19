<?php
// Admin/Controller/AdminController.php
require_once __DIR__ . "/../Model/AdminModel.php";

class AdminController
{
    private $model;

    public function __construct()
    {
        $this->model = new AdminModel();
    }

    public function handleManageUser()
    {
        $errors = ["fullname" => "", "usertype" => "", "email" => "", "phone" => "", "password" => "", "status" => ""];
        $old = ["fullname" => "", "usertype" => "", "email" => "", "phone" => "", "status" => "Active"];
        $editId = "";
        $successMsg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $editId = trim($_POST["edit_id"] ?? "");
            $result = $this->model->validateUserForm($_POST, $editId !== "");
            $errors = $result["errors"];
            $old    = $result["data"];

            if ($result["isValid"]) {
                $saved = $this->model->saveUser($old, $editId, $_POST["password"] ?? "");
                if ($saved === "duplicate") {
                    $errors["email"] = "This email is already registered in database.";
                } elseif ($saved) {
                    setcookie("last_user_action", $editId ? "Updated User $editId" : "Added User " . $old["fullname"], time() + 86400, "/");
                    $successMsg = "User (" . htmlspecialchars($old["fullname"]) . " - " . htmlspecialchars($old["usertype"]) . ") " . ($editId ? "updated" : "saved to database") . " successfully!";
                    $old = ["fullname" => "", "usertype" => "", "email" => "", "phone" => "", "status" => "Active"];
                    $editId = "";
                } else {
                    $errors["email"] = "Database error while saving user.";
                }
            }
        }

        $users = $this->model->getUsers();
        return compact("errors", "old", "editId", "successMsg", "users");
    }

    public function handleAnimalRecords()
    {
        $errors = ["animalid" => "", "age" => "", "animalname" => "", "rescue_date" => "", "species" => "", "health" => "", "breed" => "", "adoption" => "", "gender" => "", "description" => ""];
        $old = ["animalid" => "", "age" => "", "animalname" => "", "rescue_date" => "", "species" => "", "health" => "", "breed" => "", "adoption" => "Available", "gender" => "", "description" => ""];
        $editId = "";
        $successMsg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $editId = trim($_POST["edit_id"] ?? "");
            $result = $this->model->validateAnimalForm($_POST);
            $errors = $result["errors"];
            $old    = $result["data"];

            if ($result["isValid"]) {
                $saved = $this->model->saveAnimal($old, $editId);
                if ($saved === "duplicate") {
                    $errors["animalid"] = "Animal ID already exists in database.";
                } elseif ($saved) {
                    setcookie("last_animal_id", $old["animalid"], time() + 86400 * 7, "/");
                    $successMsg = "Animal Record (" . htmlspecialchars($old["animalid"]) . " - " . htmlspecialchars($old["animalname"]) . ") " . ($editId ? "updated" : "saved to database") . " successfully!";
                    $old = ["animalid" => "", "age" => "", "animalname" => "", "rescue_date" => "", "species" => "", "health" => "", "breed" => "", "adoption" => "Available", "gender" => "", "description" => ""];
                    $editId = "";
                } else {
                    $errors["animalid"] = "Database error while saving animal record.";
                }
            }
        }

        $animals = $this->model->getAnimals();
        return compact("errors", "old", "editId", "successMsg", "animals");
    }

    public function handleViewReports()
    {
        $errors = ["report_type" => "", "start_date" => "", "end_date" => "", "status" => ""];
        $old = [
            "report_type" => $_COOKIE["last_report_type"] ?? "Animal Report",
            "start_date"  => "",
            "end_date"    => "",
            "status"      => "All"
        ];
        $successMsg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $result = $this->model->validateReportFilter($_POST);
            $errors = $result["errors"];
            $old    = $result["data"];

            if ($result["isValid"]) {
                $this->model->addReport($old);
                setcookie("last_report_type", $old["report_type"], time() + 86400 * 7, "/");
                $successMsg = "Generated " . htmlspecialchars($old["report_type"]) . " from " . htmlspecialchars($old["start_date"]) . " to " . htmlspecialchars($old["end_date"]) . ".";
            }
        }

        $reports = $this->model->getReports();
        $summary = $this->model->getSummaryCounts();
        return compact("errors", "old", "successMsg", "reports", "summary");
    }
}
?>