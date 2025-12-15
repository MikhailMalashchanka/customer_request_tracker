<?php
namespace App;

class AdminController {
    private $db;
    private $auth;

    public function __construct(\PDO $db, Auth $auth) {
        $this->db = $db;
        $this->auth = $auth;
    }

    public function listTags() {
        $this->auth->ensure();
        $stmt = $this->db->query("SELECT * FROM tags ORDER BY id");
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function createTag($data) {
        $this->auth->ensure();
        if (($this->auth->user()['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Доступ запрещён']);
            return;
        }
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Требуется имя тега']);
            return;
        }
        $stmt = $this->db->prepare("INSERT INTO tags (name) VALUES (:name)");
        $stmt->execute([':name' => $name]);
        echo json_encode(['id' => $this->db->lastInsertId()]);
    }

    public function listStatuses() {
        $this->auth->ensure();
        $stmt = $this->db->query("SELECT * FROM statuses ORDER BY id");
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function createStatus($data) {
        $this->auth->ensure();
        if (($this->auth->user()['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Доступ запрещён']);
            return;
        }
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Требуется имя статуса']);
            return;
        }
        $stmt = $this->db->prepare("INSERT INTO statuses (name) VALUES (:name)");
        $stmt->execute([':name' => $name]);
        echo json_encode(['id' => $this->db->lastInsertId()]);
    }
}
