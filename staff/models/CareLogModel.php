<?php

require_once __DIR__ . '/db.php';

class CareLogModel
{
    private $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function search($animalId, $careStatus)
    {
        $sql = 'SELECT l.id, l.animal_id, l.care_status, l.care_notes, l.care_date, a.animal_name, s.full_name AS staff_name
                FROM staff_care_logs l
                JOIN public_animals a ON l.animal_id = a.animal_id
                JOIN staff_users s ON l.staff_id = s.id
                WHERE 1 = 1';
        $params = [];

        if ($animalId !== '') {
            $sql .= ' AND l.animal_id = ?';
            $params[] = $animalId;
        }

        if ($careStatus !== '') {
            $sql .= ' AND l.care_status = ?';
            $params[] = $careStatus;
        }

        $sql .= ' ORDER BY l.care_date DESC, l.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM staff_care_logs WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function add($data, $staffId)
    {
        $stmt = $this->db->prepare('INSERT INTO staff_care_logs (animal_id, staff_id, care_status, care_notes, care_date) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$data['animal_id'], $staffId, $data['care_status'], $data['care_notes'], $data['care_date']]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE staff_care_logs SET animal_id = ?, care_status = ?, care_notes = ?, care_date = ? WHERE id = ?');
        return $stmt->execute([$data['animal_id'], $data['care_status'], $data['care_notes'], $data['care_date'], $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM staff_care_logs WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function count()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM staff_care_logs')->fetchColumn();
    }
}
