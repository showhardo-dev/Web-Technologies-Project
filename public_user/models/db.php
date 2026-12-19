<?php
class mydb
{
    function openConn()
    {
        $conn = new mysqli("localhost", "root", "", "animal_shelter_management_system");
        $conn->set_charset("utf8mb4");
        return $conn;
    }
    // Prepare statements so user input cannot change SQL commands.
    private function run($conn, $sql, $types = "", ...$values)
    {
        $stmt = $conn->prepare($sql);
        if ($types !== "") $stmt->bind_param($types, ...$values);
        $stmt->execute();
        return $stmt;
    }
    // 1. Create a public user.
    function insertUser($conn, $name, $email, $password, $phone, $address, $type, $animal, $experience, $housing, $interest)
    {
        return $this->run($conn, "INSERT INTO public_users (full_name,email,password,phone,address,user_type,preferred_animal,pet_experience,housing_type,donation_interest) VALUES (?,?,?,?,?,?,?,?,?,?)", "sssssssssi", $name,$email,$password,$phone,$address,$type,$animal,$experience,$housing,$interest)->affected_rows;
    }
    // 2. Read a user for login.
    function getUserByEmail($conn, $email)
    {
        return $this->run($conn, "SELECT * FROM public_users WHERE email=?", "s", $email)->get_result()->fetch_assoc();
    }
    // 3. Display available animals.
    function getAnimals($conn)
    {
        return $this->run($conn, "SELECT * FROM public_animals WHERE status='Available' ORDER BY animal_id")->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    // 4. Search/filter animals for AJAX.
    function searchAnimals($conn, $search, $type)
    {
        $term = "%" . $search . "%";
        return $this->run($conn, "SELECT * FROM public_animals WHERE status='Available' AND (animal_name LIKE ? OR breed LIKE ? OR animal_id LIKE ?) AND (?='' OR animal_type=?) ORDER BY animal_id", "sssss", $term,$term,$term,$type,$type)->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    function getAnimal($conn, $id)
    {
        return $this->run($conn, "SELECT * FROM public_animals WHERE animal_id=? AND status='Available'", "s", $id)->get_result()->fetch_assoc();
    }
    // 5. Create adoption request.
    function insertAdoption($conn, $user, $d)
    {
        return $this->run($conn, "INSERT INTO public_adoption_requests (user_id,animal_id,adopter_name,adopter_email,adopter_phone,adopter_address,housing_type,adoption_pet_experience,adoption_reason) VALUES (?,?,?,?,?,?,?,?,?)", "issssssss", $user,$d['animal_id'],$d['adopter_name'],$d['adopter_email'],$d['adopter_phone'],$d['adopter_address'],$d['housing_type'],$d['adoption_pet_experience'],$d['adoption_reason'])->affected_rows;
    }
    // 6. Read only the logged-in user's requests.
    function getAdoptions($conn, $user)
    {
        return $this->run($conn, "SELECT r.*, a.animal_name FROM public_adoption_requests r JOIN public_animals a ON a.animal_id=r.animal_id WHERE r.user_id=? ORDER BY r.request_id DESC", "i", $user)->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    function getAdoption($conn, $user, $id)
    {
        return $this->run($conn, "SELECT r.*,a.animal_name FROM public_adoption_requests r JOIN public_animals a ON a.animal_id=r.animal_id WHERE r.user_id=? AND r.request_id=? AND r.status='Pending'", "ii", $user,$id)->get_result()->fetch_assoc();
    }
    // 7. Update an owned, pending request.
    function updateAdoption($conn, $user, $id, $d)
    {
        return $this->run($conn, "UPDATE public_adoption_requests SET animal_id=?,adopter_name=?,adopter_email=?,adopter_phone=?,adopter_address=?,housing_type=?,adoption_pet_experience=?,adoption_reason=? WHERE user_id=? AND request_id=? AND status='Pending'", "ssssssssii", $d['animal_id'],$d['adopter_name'],$d['adopter_email'],$d['adopter_phone'],$d['adopter_address'],$d['housing_type'],$d['adoption_pet_experience'],$d['adoption_reason'],$user,$id)->affected_rows;
    }
    // 8. Delete an owned, pending request.
    function deleteAdoption($conn, $user, $id)
    {
        return $this->run($conn, "DELETE FROM public_adoption_requests WHERE user_id=? AND request_id=? AND status='Pending'", "ii", $user,$id)->affected_rows;
    }
    // 9. Record a donation pledge (not a real payment).
    function insertDonation($conn, $user, $d)
    {
        return $this->run($conn, "INSERT INTO public_donations (user_id,donor_name,donor_email,donor_phone,donation_type,amount_quantity,payment_method,description) VALUES (?,?,?,?,?,?,?,?)", "isssssss", $user,$d['donor_name'],$d['donor_email'],$d['donor_phone'],$d['donation_type'],$d['amount_quantity'],$d['payment_method'],$d['description'])->affected_rows;
    }
    // 10. Read personal donation history.
    function getDonations($conn, $user)
    {
        return $this->run($conn, "SELECT * FROM public_donations WHERE user_id=? ORDER BY donation_id DESC", "i", $user)->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    function getStats($conn)
    {
        return $this->run($conn, "SELECT (SELECT COUNT(*) FROM public_animals WHERE status='Available') AS animals,(SELECT COUNT(*) FROM public_adoption_requests WHERE status='Approved') AS adoptions,(SELECT COUNT(DISTINCT user_id) FROM public_donations) AS supporters")->get_result()->fetch_assoc();
    }
    function closeConn($conn) { $conn->close(); }
}
