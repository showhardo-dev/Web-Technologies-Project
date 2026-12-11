<?php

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
        $successMsg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $result = $this->model->validateUserForm($_POST);
            $errors = $result["errors"];
            $old    = $result["data"];

            if ($result["isValid"]) {
                $successMsg = "User (" . htmlspecialchars($old["fullname"]) . " - " . htmlspecialchars($old["usertype"]) . ") validated and saved successfully!";
                $old = ["fullname" => "", "usertype" => "", "email" => "", "phone" => "", "status" => "Active"];
            }
        }

        return compact("errors", "old", "successMsg");
    }

    public function handleAnimalRecords()
    {
        $errors = ["animalid" => "", "age" => "", "animalname" => "", "rescue_date" => "", "species" => "", "health" => "", "breed" => "", "adoption" => "", "gender" => "", "description" => ""];
        $old = ["animalid" => "", "age" => "", "animalname" => "", "rescue_date" => "", "species" => "", "health" => "", "breed" => "", "adoption" => "Available", "gender" => "", "description" => ""];
        $successMsg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $result = $this->model->validateAnimalForm($_POST);
            $errors = $result["errors"];
            $old    = $result["data"];

            if ($result["isValid"]) {
                $successMsg = "Animal Record (" . htmlspecialchars($old["animalid"]) . " - " . htmlspecialchars($old["animalname"]) . ") saved successfully!";
                $old = ["animalid" => "", "age" => "", "animalname" => "", "rescue_date" => "", "species" => "", "health" => "", "breed" => "", "adoption" => "Available", "gender" => "", "description" => ""];
            }
        }

        return compact("errors", "old", "successMsg");
    }

    public function handleViewReports()
    {
        $errors = ["report_type" => "", "start_date" => "", "end_date" => "", "status" => ""];
        $old = ["report_type" => "Animal Report", "start_date" => "", "end_date" => "", "status" => "All"];
        $successMsg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $result = $this->model->validateReportFilter($_POST);
            $errors = $result["errors"];
            $old    = $result["data"];

            if ($result["isValid"]) {
                $successMsg = "Generated " . htmlspecialchars($old["report_type"]) . " from " . htmlspecialchars($old["start_date"]) . " to " . htmlspecialchars($old["end_date"]) . ".";
            }
        }

        return compact("errors", "old", "successMsg");
    }
}
?>