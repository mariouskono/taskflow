<?php

require_once __DIR__ . '/../../config/database.php';

class Task {
    private $pdo;

    public function __construct() {
        $this->pdo = getDBConnection();
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (title, description) VALUES (:title, :description)");
        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? null
        ]);
    }

    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        if (isset($data['title'])) {
            $fields[] = 'title = :title';
            $params['title'] = $data['title'];
        }
        if (isset($data['description'])) {
            $fields[] = 'description = :description';
            $params['description'] = $data['description'];
        }
        if (isset($data['is_completed'])) {
            $fields[] = 'is_completed = :is_completed';
            $params['is_completed'] = $data['is_completed'];
        }
        
        $fields[] = "updated_at = CURRENT_TIMESTAMP";
        
        $query = "UPDATE tasks SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
