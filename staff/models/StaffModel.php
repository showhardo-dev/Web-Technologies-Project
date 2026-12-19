<?php

require_once __DIR__ . '/db.php';

class StaffModel
{
    private $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM staff_users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT id, full_name, email, phone, staff_code, designation, shift, joining_date, experience, nid, emergency_contact, work_areas, address FROM staff_users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function emailExists($email, $exceptId = 0)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM staff_users WHERE email = ? AND id <> ?');
        $stmt->execute([$email, $exceptId]);
        return $stmt->fetchColumn() > 0;
    }

    public function staffCodeExists($code)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM staff_users WHERE staff_code = ?');
        $stmt->execute([$code]);
        return $stmt->fetchColumn() > 0;
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO staff_users (full_name, email, password, phone, staff_code, designation, shift, joining_date, experience, nid, emergency_contact, work_areas, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['phone'],
            $data['staff_id'],
            $data['designation'],
            $data['shift'],
            $data['joining_date'],
            $data['experience'],
            $data['nid'],
            $data['emergency_contact'],
            implode(',', $data['workArea']),
            $data['address']
        ]);
    }

    public function updateProfile($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE staff_users SET full_name = ?, phone = ?, designation = ?, shift = ?, experience = ?, emergency_contact = ?, work_areas = ?, address = ? WHERE id = ?');
        return $stmt->execute([
            $data['full_name'],
            $data['phone'],
            $data['designation'],
            $data['shift'],
            $data['experience'],
            $data['emergency_contact'],
            implode(',', $data['workArea']),
            $data['address'],
            $id
        ]);
    }

    public function getPasswordHash($id)
    {
        $stmt = $this->db->prepare('SELECT password FROM staff_users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetchColumn();
    }

    public function updatePassword($id, $password)
    {
        $stmt = $this->db->prepare('UPDATE staff_users SET password = ? WHERE id = ?');
        return $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }
}
