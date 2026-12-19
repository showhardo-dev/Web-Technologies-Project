<?php

require_once __DIR__ . '/db.php';

class InventoryModel
{
    private $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function search($keyword, $category)
    {
        $sql = 'SELECT * FROM staff_inventory WHERE (item_name LIKE ? OR storage_location LIKE ?)';
        $like = '%' . $keyword . '%';
        $params = [$like, $like];

        if ($category !== '') {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }

        $sql .= ' ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM staff_inventory WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare('INSERT INTO staff_inventory (item_name, category, quantity, storage_location, notes) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$data['item_name'], $data['category'], $data['quantity'], $data['storage_location'], $data['notes']]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE staff_inventory SET item_name = ?, category = ?, quantity = ?, storage_location = ?, notes = ? WHERE id = ?');
        return $stmt->execute([$data['item_name'], $data['category'], $data['quantity'], $data['storage_location'], $data['notes'], $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM staff_inventory WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function count($lowOnly = false)
    {
        $sql = 'SELECT COUNT(*) FROM staff_inventory';

        if ($lowOnly) {
            $sql .= ' WHERE quantity < 10';
        }

        return (int)$this->db->query($sql)->fetchColumn();
    }
}
