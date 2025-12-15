<?php
namespace App;

class Auth {
    private $db; 

    public function __construct(\PDO $db) {
        $this->db = $db;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register(string $email, string $password, string $name = ''): array {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            return ['error' => 'Пользователь с таким email уже существует'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("INSERT INTO users (email, password_hash, name, role, created_at)
            VALUES (:email, :password_hash, :name, 'client', NOW())");
        $stmt->execute([
            ':email' => $email,
            ':password_hash' => $hash,
            ':name' => $name
        ]);

        $id = $this->db->lastInsertId();

        $_SESSION['user'] = [
            'id' => (int)$id,
            'email' => $email,
            'name' => $name,
            'role' => 'client'
        ];

        return ['ok' => true, 'user' => $_SESSION['user']];
    }

    public function login(string $email, string $password): array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$user) {
            return ['error' => 'Неверно указаны email или пароль'];
        }

        if (!password_verify($password, $user['password_hash'])) {
            return ['error' => 'Неверно указаны email или пароль'];
        }

        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => $user['role']
        ];

        return ['ok' => true, 'user' => $_SESSION['user']];
    }

    public function logout(): void {
        unset($_SESSION['user']);
        session_destroy();
    }

    public function user(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public function ensure(): void {
        if (!$this->user()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
    }
}
