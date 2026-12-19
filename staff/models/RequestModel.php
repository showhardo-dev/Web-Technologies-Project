<?php

require_once __DIR__ . '/db.php';

class RequestModel
{
    private $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function search($keyword, $status)
    {
        $sql = 'SELECT r.request_id, r.animal_id, r.adopter_name, r.adopter_email, r.adopter_phone, r.housing_type, r.adoption_reason, r.status, r.created_at, a.animal_name, a.animal_type
                FROM public_adoption_requests r
                JOIN public_animals a ON r.animal_id = a.animal_id
                WHERE (r.adopter_name LIKE ? OR a.animal_name LIKE ? OR r.animal_id LIKE ?)';
        $like = '%' . $keyword . '%';
        $params = [$like, $like, $like];

        if ($status !== '') {
            $sql .= ' AND r.status = ?';
            $params[] = $status;
        }

        $sql .= ' ORDER BY r.request_id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM public_adoption_requests WHERE request_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function setStatus($id, $status)
    {
        $stmt = $this->db->prepare('UPDATE public_adoption_requests SET status = ? WHERE request_id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function rejectOthers($animalId, $exceptId)
    {
        $stmt = $this->db->prepare("UPDATE public_adoption_requests SET status = 'Rejected' WHERE animal_id = ? AND request_id <> ? AND status = 'Pending'");
        return $stmt->execute([$animalId, $exceptId]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM public_adoption_requests WHERE request_id = ?');
        return $stmt->execute([$id]);
    }

    public function count($status = '')
    {
        if ($status === '') {
            return (int)$this->db->query('SELECT COUNT(*) FROM public_adoption_requests')->fetchColumn();
        }

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM public_adoption_requests WHERE status = ?');
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }
}
