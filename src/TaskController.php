<?php
namespace App;

class TaskController {
    private $db;
    private $auth;

    public function __construct(\PDO $db, Auth $auth) {
        $this->db = $db;
        $this->auth = $auth;
    }

    public function listTasks() {
        $user = $this->auth->user();
        if (!$user) {
            echo json_encode([]);
            return;
        }

        if ($user['role'] === 'admin') {
            $stmt = $this->db->query("SELECT * FROM tasks ORDER BY id DESC");
            $tasks = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM tasks WHERE user_id = :uid ORDER BY id DESC");
            $stmt->execute([':uid' => $user['id']]);
            $tasks = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        echo json_encode($tasks);
    }

    public function createTask($data, $user) {
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($title === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Требуется заголовок']);
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO tasks (user_id, title, description, status_id, created_at, updated_at)
            VALUES (:uid, :title, :desc, :status, NOW(), NOW())");
        $status = 1; 
        $stmt->execute([
            ':uid' => $user['id'],
            ':title' => $title,
            ':desc' => $description,
            ':status' => $status
        ]);

        echo json_encode(['id' => $this->db->lastInsertId()]);
    }

    public function getTask(int $id) {
        $stmt = $this->db->prepare("SELECT t.*, s.name as status FROM tasks t
            LEFT JOIN statuses s ON s.id = t.status_id WHERE t.id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $task = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Задача не найдена']);
            return;
        }

        $stmt = $this->db->prepare("SELECT r.*, u.name as user_name FROM responses r
            LEFT JOIN users u ON u.id = r.user_id WHERE r.task_id = :id ORDER BY r.created_at");
        $stmt->execute([':id' => $id]);
        $responses = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $task['responses'] = $responses ?: [];

        echo json_encode($task);
    }

    public function updateTask(int $id, $data) {
        $user = $this->auth->user();

        if ($user['role'] !== 'admin') {
            $stmt = $this->db->prepare("SELECT user_id FROM tasks WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row || $row['user_id'] != $user['id']) {
                http_response_code(403);
                echo json_encode(['error' => 'Нет доступа']);
                return;
            }
        }

        $fields = [];
        $params = [':id' => $id];
        if (isset($data['title'])) { $fields[] = "title = :title"; $params[':title'] = $data['title']; }
        if (isset($data['description'])) { $fields[] = "description = :description"; $params[':description'] = $data['description']; }
        if (isset($data['status_id'])) { $fields[] = "status_id = :status_id"; $params[':status_id'] = $data['status_id']; }

        if (empty($fields)) {
            echo json_encode(['ok' => true]);
            return;
        }

        $sql = "UPDATE tasks SET " . implode(", ", $fields) . ", updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        echo json_encode(['ok' => true]);
    }

    public function deleteTask(int $id) {
        $user = $this->auth->user();
        if ($user['role'] !== 'admin') {
            $stmt = $this->db->prepare("SELECT user_id FROM tasks WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row || $row['user_id'] != $user['id']) {
                http_response_code(403);
                echo json_encode(['error' => 'Нет доступа']);
                return;
            }
        }

        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['ok' => true]);
    }

    public function addResponse(int $taskId, $data, $user) {
        $message = trim($data['message'] ?? '');
        if ($message === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Требуется сообщение']);
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO responses (task_id, user_id, message, created_at)
            VALUES (:task_id, :user_id, :message, NOW())");
        $stmt->execute([
            ':task_id' => $taskId,
            ':user_id' => $user['id'],
            ':message' => $message
        ]);

        echo json_encode(['id' => $this->db->lastInsertId()]);
    }
}
