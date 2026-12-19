<?php

require_once __DIR__ . '/db.php';

class AnimalModel
{
    private $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function search($keyword, $type, $status)
    {
        $sql = 'SELECT * FROM public_animals WHERE (animal_id LIKE ? OR animal_name LIKE ? OR breed LIKE ?)';
        $like = '%' . $keyword . '%';
        $params = [$like, $like, $like];

        if ($type !== '') {
            $sql .= ' AND animal_type = ?';
            $params[] = $type;
        }

        if ($status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }

        $sql .= ' ORDER BY animal_id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM public_animals WHERE animal_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function options()
    {
        return $this->db->query('SELECT animal_id, animal_name, animal_type FROM public_animals ORDER BY animal_name')->fetchAll();
    }

    public function nextId()
    {
        $ids = $this->db->query('SELECT animal_id FROM public_animals')->fetchAll(PDO::FETCH_COLUMN);
        $max = 0;

        foreach ($ids as $id) {
            $number = (int)substr($id, 1);

            if ($number > $max) {
                $max = $number;
            }
        }

        return 'A' . str_pad($max + 1, 3, '0', STR_PAD_LEFT);
    }

    public function add($data)
    {
        $id = $this->nextId();
        $stmt = $this->db->prepare('INSERT INTO public_animals (animal_id, animal_name, animal_type, breed, age, gender, health, temperament, status, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$id, $data['animal_name'], $data['animal_type'], $data['breed'], $data['age'], $data['gender'], $data['health'], $data['temperament'], $data['status'], $data['image_url']]);
        return $id;
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE public_animals SET animal_name = ?, animal_type = ?, breed = ?, age = ?, gender = ?, health = ?, temperament = ?, status = ?, image_url = ? WHERE animal_id = ?');
        return $stmt->execute([$data['animal_name'], $data['animal_type'], $data['breed'], $data['age'], $data['gender'], $data['health'], $data['temperament'], $data['status'], $data['image_url'], $id]);
    }

    public function setStatus($id, $status)
    {
        $stmt = $this->db->prepare('UPDATE public_animals SET status = ? WHERE animal_id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function requestCount($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM public_adoption_requests WHERE animal_id = ?');
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM public_animals WHERE animal_id = ?');
        return $stmt->execute([$id]);
    }

    public function count($status = '')
    {
        if ($status === '') {
            return (int)$this->db->query('SELECT COUNT(*) FROM public_animals')->fetchColumn();
        }

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM public_animals WHERE status = ?');
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }
}
