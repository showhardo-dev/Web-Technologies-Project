<?php
class AdminModel
{
    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli('localhost', 'root', '', 'animal_shelter_management_system');
        $this->conn->set_charset('utf8mb4');
    }

    private function run($sql, $types = '', ...$values)
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$values);
        }
        $stmt->execute();
        return $stmt;
    }

    private function rows($sql, $types = '', ...$values)
    {
        return $this->run($sql, $types, ...$values)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function countRows($sql, $types = '', ...$values)
    {
        return (int)$this->run($sql, $types, ...$values)->get_result()->fetch_assoc()['total'];
    }

    private function fields($data, $keys)
    {
        $clean = [];
        foreach ($keys as $key) {
            $clean[$key] = is_string($data[$key] ?? null) ? trim($data[$key]) : '';
        }
        return $clean;
    }

    public function hasAdmin()
    {
        return $this->countRows('SELECT COUNT(*) AS total FROM admin_users') > 0;
    }

    public function createFirstAdmin($name, $email, $password)
    {
        // Fixed primary key prevents two simultaneous setup requests.
        return $this->run('INSERT INTO admin_users (admin_id, full_name, email, password) VALUES (1, ?, ?, ?)',
            'sss', $name, $email, password_hash($password, PASSWORD_DEFAULT))->affected_rows === 1;
    }

    public function findAdmin($email)
    {
        return $this->run('SELECT admin_id, full_name, email, password FROM admin_users WHERE email = ?',
            's', $email)->get_result()->fetch_assoc();
    }

    // Operations 1-4: animal create/read/update/delete. Both Admin and Staff use public_animals.
    public function getAnimals($keyword = '')
    {
        $like = '%' . $keyword . '%';
        return $this->rows("SELECT animal_id AS animalid, animal_name AS animalname, animal_type AS species,
            breed, age, gender, health, temperament, status AS adoption, image_url
            FROM public_animals WHERE animal_id LIKE ? OR animal_name LIKE ? OR animal_type LIKE ? OR breed LIKE ?
            ORDER BY animal_id DESC", 'ssss', $like, $like, $like, $like);
    }

    public function validateAnimalForm($post)
    {
        $keys = ['animalid','animalname','species','breed','age','gender','health','temperament','adoption','image_url'];
        $d = $this->fields($post, $keys);
        $errors = array_fill_keys($keys, '');
        if (!preg_match('/^A[0-9]{3}$/D', $d['animalid'])) $errors['animalid'] = 'Use A followed by three digits (example A101).';
        if (!preg_match('/^[A-Za-z ]{1,100}$/D', $d['animalname'])) $errors['animalname'] = 'Enter a name (letters and spaces, maximum 100).';
        if (!in_array($d['species'], ['Dog','Cat','Bird','Other'], true)) $errors['species'] = 'Choose an animal type.';
        if ($d['breed'] === '' || strlen($d['breed']) > 100) $errors['breed'] = 'Enter a breed (maximum 100 characters).';
        if ($d['age'] === '' || strlen($d['age']) > 30 || !preg_match('/^[0-9]+(?:[.][0-9]+)?(?:\s+(?:days?|weeks?|months?|years?))?$/iD', $d['age'])) $errors['age'] = 'Enter age, e.g. 3 Years or 6 Months.';
        if (!in_array($d['gender'], ['Male','Female'], true)) $errors['gender'] = 'Choose a gender.';
        if ($d['health'] === '' || strlen($d['health']) > 40) $errors['health'] = 'Enter a health status (maximum 40 characters).';
        if ($d['temperament'] === '' || strlen($d['temperament']) > 50) $errors['temperament'] = 'Enter temperament (maximum 50 characters).';
        if (!in_array($d['adoption'], ['Available','Adopted','Not Available'], true)) $errors['adoption'] = 'Choose a valid adoption status.';
        if ($d['image_url'] !== '' && (strlen($d['image_url']) > 500 || !filter_var($d['image_url'], FILTER_VALIDATE_URL) || !in_array(parse_url($d['image_url'], PHP_URL_SCHEME), ['http','https'], true))) {
            $errors['image_url'] = 'Enter a valid HTTP or HTTPS image URL, or leave empty.';
        }
        return ['isValid' => empty(array_filter($errors)), 'errors' => $errors, 'data' => $d];
    }

    public function saveAnimal($d, $editId = '')
    {
        $age = $d['age'];
        if (preg_match('/^[0-9]+$/D', $age)) $age .= ((int)$age === 1 ? ' Year' : ' Years');
        $image = $d['image_url'];
        if ($image === '') {
            $images = [
                'Dog' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=700&q=80',
                'Cat' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?auto=format&fit=crop&w=700&q=80',
                'Bird' => 'https://images.unsplash.com/photo-1544923408-75c5cef46f14?auto=format&fit=crop&w=700&q=80'
            ];
            $image = $images[$d['species']] ?? '';
        }
        if ($editId !== '') {
            if ($editId !== $d['animalid'] || !preg_match('/^A[0-9]{3}$/D', $editId)) return false;
            if (!$this->countRows('SELECT COUNT(*) AS total FROM public_animals WHERE animal_id=?', 's', $editId)) return false;
            $this->run('UPDATE public_animals SET animal_name=?, animal_type=?, breed=?, age=?, gender=?, health=?, temperament=?, status=?, image_url=? WHERE animal_id=?',
                'ssssssssss', $d['animalname'], $d['species'], $d['breed'], $age, $d['gender'], $d['health'], $d['temperament'], $d['adoption'], $image, $editId);
            return true;
        }
        $this->run('INSERT INTO public_animals (animal_id, animal_name, animal_type, breed, age, gender, health, temperament, status, image_url) VALUES (?,?,?,?,?,?,?,?,?,?)',
            'ssssssssss', $d['animalid'], $d['animalname'], $d['species'], $d['breed'], $age, $d['gender'], $d['health'], $d['temperament'], $d['adoption'], $image);
        return true;
    }

    public function deleteAnimal($id)
    {
        // Staff care uses ON DELETE CASCADE; do not silently delete care history.
        // Other linked adoption and volunteer records are protected by foreign keys.
        $hasStaffCare = $this->countRows("SELECT COUNT(*) AS total FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='staff_care_logs'");
        if ($hasStaffCare) {
            return $this->run('DELETE FROM public_animals WHERE animal_id=? AND NOT EXISTS (SELECT 1 FROM staff_care_logs WHERE animal_id=?)',
                'ss', $id, $id)->affected_rows === 1;
        }
        return $this->run('DELETE FROM public_animals WHERE animal_id=?', 's', $id)->affected_rows === 1;
    }

    // Operations 5-8: create/read/update/delete real PUBLIC user accounts.
    public function getUsers($keyword = '')
    {
        $like = '%' . $keyword . '%';
        return $this->rows('SELECT user_id AS userid, full_name AS fullname, email, phone, user_type AS usertype
            FROM public_users WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR user_type LIKE ? ORDER BY user_id DESC',
            'ssss', $like, $like, $like, $like);
    }

    public function validateUserForm($post, $isEdit = false)
    {
        $d = $this->fields($post, ['fullname','usertype','email','phone']);
        $errors = array_fill_keys(['fullname','usertype','email','phone','password'], '');
        $password = is_string($post['password'] ?? null) ? $post['password'] : '';
        if (!preg_match('/^[A-Za-z ]{5,100}$/D', $d['fullname'])) $errors['fullname'] = 'Enter 5 to 100 letters and spaces.';
        if (!in_array($d['usertype'], ['Donor','Adopter','Both'], true)) $errors['usertype'] = 'Choose Donor, Adopter or Both.';
        if (strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        if (!preg_match('/^01[3-9][0-9]{8}$/D', $d['phone'])) $errors['phone'] = 'Enter a valid Bangladesh phone number.';
        if ((!$isEdit || $password !== '') && (strlen($password) < 6 || strlen($password) > 72 || !preg_match('/[0-9]/', $password) || strpos($password, "\0") !== false)) {
            $errors['password'] = 'Use 6 to 72 characters and at least one number.';
        }
        return ['isValid' => empty(array_filter($errors)), 'errors' => $errors, 'data' => $d];
    }

    public function saveUser($d, $editId, $password)
    {
        $interest = in_array($d['usertype'], ['Donor','Both'], true) ? 1 : 0;
        if ($editId !== '') {
            $id = (int)$editId;
            if (!$this->countRows('SELECT COUNT(*) AS total FROM public_users WHERE user_id=?', 'i', $id)) return false;
            if ($password !== '') {
                $this->run('UPDATE public_users SET full_name=?, email=?, phone=?, user_type=?, donation_interest=?, password=? WHERE user_id=?',
                    'ssssisi', $d['fullname'], $d['email'], $d['phone'], $d['usertype'], $interest, password_hash($password, PASSWORD_DEFAULT), $id);
            } else {
                $this->run('UPDATE public_users SET full_name=?, email=?, phone=?, user_type=?, donation_interest=? WHERE user_id=?',
                    'ssssii', $d['fullname'], $d['email'], $d['phone'], $d['usertype'], $interest, $id);
            }
            return true;
        }
        // The remaining profile fields use consistent defaults; public user may provide details on their own forms.
        $this->run("INSERT INTO public_users (full_name,email,password,phone,address,user_type,preferred_animal,pet_experience,housing_type,donation_interest)
            VALUES (?,?,?,?,'',?,'Other','No','Other',?)",
            'sssssi', $d['fullname'], $d['email'], password_hash($password, PASSWORD_DEFAULT), $d['phone'], $d['usertype'], $interest);
        return true;
    }

    public function deleteUser($id)
    {
        return $this->run('DELETE FROM public_users WHERE user_id=?', 'i', (int)$id)->affected_rows === 1;
    }

    // Real counts; dates are available only in adoption and donation tables.
    public function validateReportFilter($post)
    {
        $d = $this->fields($post, ['report_type','start_date','end_date','status']);
        $errors = array_fill_keys(array_keys($d), '');
        $statuses = $this->reportStatuses($d['report_type']);
        if (!in_array($d['report_type'], ['Animal Report','User Report','Adoption Report','Health Report','Donation Report'], true)) $errors['report_type'] = 'Choose a report type.';
        if (!in_array($d['status'], $statuses, true)) $errors['status'] = 'Choose a valid filter.';
        $dated = in_array($d['report_type'], ['Adoption Report','Donation Report'], true);
        foreach (['start_date','end_date'] as $k) {
            if ($d[$k] === '') continue;
            if (!$dated) $errors[$k] = 'Dates are available only for adoption and donation reports.';
            elseif (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $d[$k], $m) || !checkdate((int)$m[2], (int)$m[3], (int)$m[1])) $errors[$k] = 'Choose a valid date.';
        }
        if ($d['start_date'] && $d['end_date'] && $d['start_date'] > $d['end_date']) $errors['end_date'] = 'End date cannot be before start date.';
        return ['isValid'=>empty(array_filter($errors)), 'errors'=>$errors, 'data'=>$d];
    }

    public function reportStatuses($type)
    {
        switch ($type) {
            case 'Animal Report': return ['All','Available','Adopted','Not Available'];
            case 'Health Report': return ['All','Healthy','Needs Care','Under Treatment'];
            case 'Adoption Report': return ['All','Pending','Approved','Rejected'];
            case 'User Report': return ['All','Donor','Adopter','Both'];
            default: return ['All'];
        }
    }

    public function makeReport($d)
    {
        $tables = ['Animal Report'=>'public_animals','Health Report'=>'public_animals','User Report'=>'public_users','Adoption Report'=>'public_adoption_requests','Donation Report'=>'public_donations'];
        $columns = ['Animal Report'=>'status','Health Report'=>'health','User Report'=>'user_type','Adoption Report'=>'status'];
        $sql = 'SELECT COUNT(*) AS total FROM ' . $tables[$d['report_type']] . ' WHERE 1=1';
        $types = ''; $values = [];
        if ($d['status'] !== 'All' && isset($columns[$d['report_type']])) {
            $sql .= ' AND ' . $columns[$d['report_type']] . '=?'; $types .= 's'; $values[] = $d['status'];
        }
        if (in_array($d['report_type'], ['Adoption Report','Donation Report'], true)) {
            if ($d['start_date'] !== '') { $sql .= ' AND DATE(created_at)>=?'; $types .= 's'; $values[] = $d['start_date']; }
            if ($d['end_date'] !== '') { $sql .= ' AND DATE(created_at)<=?'; $types .= 's'; $values[] = $d['end_date']; }
        }
        $report = ['report_id'=>bin2hex(random_bytes(4)), 'report_type'=>$d['report_type'], 'total_count'=>$this->countRows($sql,$types,...$values),
            'filter'=>$d['status'] . ($d['start_date'] || $d['end_date'] ? ' | ' . ($d['start_date'] ?: 'Any') . ' to ' . ($d['end_date'] ?: 'Any') : ''),
            'generated_on'=>date('Y-m-d H:i')];
        $_SESSION['admin_reports'][] = $report;
        return $report;
    }

    public function getReports()
    {
        return array_values($_SESSION['admin_reports'] ?? []);
    }

    public function deleteReport($id)
    {
        $before = count($this->getReports());
        $_SESSION['admin_reports'] = array_values(array_filter($this->getReports(), function ($r) use ($id) { return $r['report_id'] !== $id; }));
        return count($_SESSION['admin_reports']) < $before;
    }

    public function getSummaryCounts()
    {
        return [
            'total'=>$this->countRows('SELECT COUNT(*) AS total FROM public_animals'),
            'adopted'=>$this->countRows("SELECT COUNT(*) AS total FROM public_animals WHERE status='Adopted'"),
            'treatment'=>$this->countRows("SELECT COUNT(*) AS total FROM public_animals WHERE health='Under Treatment'"),
            'available'=>$this->countRows("SELECT COUNT(*) AS total FROM public_animals WHERE status='Available'")
        ];
    }
}
