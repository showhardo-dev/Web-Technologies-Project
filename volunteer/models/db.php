<?php
// Model: database connection and all SQL operations of the Volunteer module.
class VolunteerModel
{
    function openConn()
    {
        $conn = new mysqli("localhost", "root", "", "animal_shelter_management_system");
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    function closeConn($conn)
    {
        $conn->close();
    }

    // Prepared statements keep user input separate from the SQL command.
    private function run($conn, $sql, $types, ...$values)
    {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
        return $stmt;
    }

    // Build a LIKE pattern. % and _ typed by the user are searched as normal characters.
    private function likeTerm($search)
    {
        return "%" . addcslashes($search, "%_\\") . "%";
    }

    /* ---------- Volunteer account ---------- */

    // 1. CREATE: register a volunteer. Returns the new volunteer's number.
    function insertVolunteer($conn, $d, $passwordHash)
    {
        $sql = "INSERT INTO volunteer_users (full_name, date_of_birth, gender, email, phone, password, address,
                    area_of_interest, available_days, preferred_time, available_from, experience,
                    emergency_name, emergency_relation, emergency_phone)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        $this->run($conn, $sql, "sssssssssssssss",
            $d["fullname"], $d["dob"], $d["gender"], $d["email"], $d["phone"], $passwordHash, $d["address"],
            $d["area"], implode(",", $d["days"]), $d["shift"], $d["startdate"], $d["experience"],
            $d["ecname"], $d["ecrelation"], $d["ecphone"]);
        return $conn->insert_id;
    }

    // 2. READ: find a volunteer for login.
    function getVolunteer($conn, $volunteerId)
    {
        $sql = "SELECT volunteer_id, full_name, password FROM volunteer_users WHERE volunteer_id=?";
        return $this->run($conn, $sql, "i", $volunteerId)->get_result()->fetch_assoc();
    }

    /* ---------- Shared animal table (read only) ---------- */

    // 3. READ: find an animal by its ID.
    function getAnimal($conn, $animalId)
    {
        $sql = "SELECT animal_id, animal_name, animal_type FROM public_animals WHERE animal_id=?";
        return $this->run($conn, $sql, "s", $animalId)->get_result()->fetch_assoc();
    }

    /* ---------- Tasks (each volunteer can use only their own) ---------- */

    // 4. CREATE: add a task.
    function insertTask($conn, $volunteerId, $d)
    {
        $sql = "INSERT INTO volunteer_tasks (volunteer_id, task_name, task_date, task_time, task_status) VALUES (?,?,?,?,?)";
        return $this->run($conn, $sql, "issss", $volunteerId,
            $d["task_name"], $d["task_date"], $d["task_time"], $d["task_status"])->affected_rows;
    }

    // 5. READ: display/search tasks. Empty search and status return every task.
    function searchTasks($conn, $volunteerId, $search, $status)
    {
        $sql = "SELECT task_id, task_name, task_date, TIME_FORMAT(task_time,'%H:%i') AS task_time, task_status
                FROM volunteer_tasks
                WHERE volunteer_id=? AND task_name LIKE ? AND (?='' OR task_status=?)
                ORDER BY task_date DESC, task_time DESC";
        return $this->run($conn, $sql, "isss", $volunteerId, $this->likeTerm($search), $status, $status)
            ->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Read one task for the edit form.
    function getTask($conn, $volunteerId, $taskId)
    {
        $sql = "SELECT task_id, task_name, task_date, TIME_FORMAT(task_time,'%H:%i') AS task_time, task_status
                FROM volunteer_tasks WHERE volunteer_id=? AND task_id=?";
        return $this->run($conn, $sql, "ii", $volunteerId, $taskId)->get_result()->fetch_assoc();
    }

    // 6. UPDATE: edit a task.
    function updateTask($conn, $volunteerId, $taskId, $d)
    {
        $sql = "UPDATE volunteer_tasks SET task_name=?, task_date=?, task_time=?, task_status=? WHERE volunteer_id=? AND task_id=?";
        return $this->run($conn, $sql, "ssssii",
            $d["task_name"], $d["task_date"], $d["task_time"], $d["task_status"], $volunteerId, $taskId)->affected_rows;
    }

    // 7. DELETE: remove a task.
    function deleteTask($conn, $volunteerId, $taskId)
    {
        $sql = "DELETE FROM volunteer_tasks WHERE volunteer_id=? AND task_id=?";
        return $this->run($conn, $sql, "ii", $volunteerId, $taskId)->affected_rows;
    }

    /* ---------- Rescues ---------- */

    // 8. CREATE: add a rescue.
    function insertRescue($conn, $volunteerId, $d)
    {
        $sql = "INSERT INTO volunteer_rescues (volunteer_id, reporter_name, reporter_id, reporter_phone, rescue_type,
                    location, rescue_date, rescue_time, rescue_status) VALUES (?,?,?,?,?,?,?,?,?)";
        return $this->run($conn, $sql, "issssssss", $volunteerId,
            $d["reporter_name"], $d["reporter_id"], $d["reporter_phone"], $d["rescue_type"],
            $d["location"], $d["rescue_date"], $d["rescue_time"], $d["rescue_status"])->affected_rows;
    }

    // 9. READ: display/search rescues.
    function searchRescues($conn, $volunteerId, $search, $status)
    {
        $term = $this->likeTerm($search);
        $sql = "SELECT rescue_id, reporter_name, reporter_id, reporter_phone, rescue_type, location, rescue_date,
                    TIME_FORMAT(rescue_time,'%H:%i') AS rescue_time, rescue_status
                FROM volunteer_rescues
                WHERE volunteer_id=? AND (reporter_name LIKE ? OR rescue_type LIKE ? OR location LIKE ?)
                    AND (?='' OR rescue_status=?)
                ORDER BY rescue_date DESC, rescue_time DESC";
        return $this->run($conn, $sql, "isssss", $volunteerId, $term, $term, $term, $status, $status)
            ->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Read one rescue for the edit form.
    function getRescue($conn, $volunteerId, $rescueId)
    {
        $sql = "SELECT rescue_id, reporter_name, reporter_id, reporter_phone, rescue_type, location, rescue_date,
                    TIME_FORMAT(rescue_time,'%H:%i') AS rescue_time, rescue_status
                FROM volunteer_rescues WHERE volunteer_id=? AND rescue_id=?";
        return $this->run($conn, $sql, "ii", $volunteerId, $rescueId)->get_result()->fetch_assoc();
    }

    // 10. UPDATE: edit a rescue.
    function updateRescue($conn, $volunteerId, $rescueId, $d)
    {
        $sql = "UPDATE volunteer_rescues SET reporter_name=?, reporter_id=?, reporter_phone=?, rescue_type=?,
                    location=?, rescue_date=?, rescue_time=?, rescue_status=? WHERE volunteer_id=? AND rescue_id=?";
        return $this->run($conn, $sql, "ssssssssii",
            $d["reporter_name"], $d["reporter_id"], $d["reporter_phone"], $d["rescue_type"],
            $d["location"], $d["rescue_date"], $d["rescue_time"], $d["rescue_status"], $volunteerId, $rescueId)->affected_rows;
    }

    // 11. DELETE: remove a rescue.
    function deleteRescue($conn, $volunteerId, $rescueId)
    {
        $sql = "DELETE FROM volunteer_rescues WHERE volunteer_id=? AND rescue_id=?";
        return $this->run($conn, $sql, "ii", $volunteerId, $rescueId)->affected_rows;
    }

    /* ---------- Animal care records ---------- */

    // 12. CREATE: add a care record.
    function insertCare($conn, $volunteerId, $d)
    {
        $sql = "INSERT INTO volunteer_care_records (volunteer_id, animal_id, care_date, food_provided, health_condition,
                    care_notes, behavior, behavior_details) VALUES (?,?,?,?,?,?,?,?)";
        return $this->run($conn, $sql, "isssssss", $volunteerId,
            $d["animal_id"], $d["care_date"], $d["food_provided"], $d["health_condition"],
            $d["care_notes"], $d["behavior"], $d["behavior_details"])->affected_rows;
    }

    // 13. READ: display/search care records. The animal's name and type come from the shared table.
    function searchCare($conn, $volunteerId, $search, $health)
    {
        $term = $this->likeTerm($search);
        $sql = "SELECT c.care_id, c.animal_id, a.animal_name, a.animal_type, c.care_date, c.food_provided,
                    c.health_condition, c.care_notes, c.behavior, c.behavior_details
                FROM volunteer_care_records c JOIN public_animals a ON a.animal_id=c.animal_id
                WHERE c.volunteer_id=? AND (c.animal_id LIKE ? OR a.animal_name LIKE ? OR c.food_provided LIKE ?)
                    AND (?='' OR c.health_condition=?)
                ORDER BY c.care_date DESC, c.care_id DESC";
        return $this->run($conn, $sql, "isssss", $volunteerId, $term, $term, $term, $health, $health)
            ->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Read one care record for the edit form.
    function getCare($conn, $volunteerId, $careId)
    {
        $sql = "SELECT c.*, a.animal_name, a.animal_type
                FROM volunteer_care_records c JOIN public_animals a ON a.animal_id=c.animal_id
                WHERE c.volunteer_id=? AND c.care_id=?";
        return $this->run($conn, $sql, "ii", $volunteerId, $careId)->get_result()->fetch_assoc();
    }

    // 14. UPDATE: edit a care record.
    function updateCare($conn, $volunteerId, $careId, $d)
    {
        $sql = "UPDATE volunteer_care_records SET animal_id=?, care_date=?, food_provided=?, health_condition=?,
                    care_notes=?, behavior=?, behavior_details=? WHERE volunteer_id=? AND care_id=?";
        return $this->run($conn, $sql, "sssssssii",
            $d["animal_id"], $d["care_date"], $d["food_provided"], $d["health_condition"],
            $d["care_notes"], $d["behavior"], $d["behavior_details"], $volunteerId, $careId)->affected_rows;
    }

    // 15. DELETE: remove a care record.
    function deleteCare($conn, $volunteerId, $careId)
    {
        $sql = "DELETE FROM volunteer_care_records WHERE volunteer_id=? AND care_id=?";
        return $this->run($conn, $sql, "ii", $volunteerId, $careId)->affected_rows;
    }
}
