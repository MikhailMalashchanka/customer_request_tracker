<?php
namespace App;

use PDO;

class Database {
    private $config;
    private $pdo;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function pdo(): PDO {
        if ($this->pdo) {
            return $this->pdo;
        }

        $db = $this->config;

        $this->pdo = new PDO(
            $db['dsn'],
            $db['user'] ?? null,
            $db['pass'] ?? null,
            $db['options'] ?? []
        );

        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $this->pdo;
    }
}
