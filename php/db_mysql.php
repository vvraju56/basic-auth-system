<?php

class MySQLDB {
    private string $host;
    private string $dbName;
    private string $user;
    private string $pass;
    private PDO $conn;

    public function __construct() {
        $this->host = getenv('MYSQL_HOST') ?: '127.0.0.1';
        $this->dbName = getenv('MYSQL_DATABASE') ?: 'auth_system';
        $this->user = getenv('MYSQL_USER') ?: 'root';
        $this->pass = getenv('MYSQL_PASSWORD') ?: '';

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die('MySQL connection failed.');
        }
    }

    public function registerUser(string $username, string $email, string $plainPassword): bool {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        $sql = 'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)';
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $hash,
        ]);
    }

    public function emailExists(string $email): bool {
        $sql = 'SELECT id FROM users WHERE email = :email LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);

        return (bool) $stmt->fetch();
    }

    public function verifyUser(string $email, string $password): ?array {
        $sql = 'SELECT id, username, email, password FROM users WHERE email = :email LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            return null;
        }

        if (!password_verify($password, $user['password'])) {
            return null;
        }

        return [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
        ];
    }

    public function getUserPublicByEmail(string $email): ?array {
        $sql = 'SELECT id, username, email FROM users WHERE email = :email LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();
        return $user ?: null;
    }
}

$mysqlDb = new MySQLDB();
