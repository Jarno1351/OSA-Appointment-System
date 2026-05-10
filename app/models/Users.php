<?php

require_once __DIR__ . '/../config/database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Register user
    public function create($data)
    {
        $query = "
            INSERT INTO users
            (
                role_id,
                username,
                email,
                password_hash
            )
            VALUES
            (
                :role_id,
                :username,
                :email,
                :password_hash
            )
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':role_id' => $data['role_id'],
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':password_hash' => $data['password_hash']
        ]);
    }

    // Find user by email
    public function findByEmail($email)
    {
        $query = "
            SELECT *
            FROM users
            WHERE email = :email
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}