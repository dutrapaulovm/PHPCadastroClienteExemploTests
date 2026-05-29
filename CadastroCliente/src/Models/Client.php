<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Client
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public ?string $phone;

    public function __construct(string $name = '', string $email = '', ?string $phone = null)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM clients ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $client = $stmt->fetch();
        return $client ?: null;
    }

    public function save(): bool
    {
        $pdo = Database::getConnection();
        
        if ($this->id) {
            // Update
            $stmt = $pdo->prepare("UPDATE clients SET name = :name, email = :email, phone = :phone WHERE id = :id");
            return $stmt->execute([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'id' => $this->id
            ]);
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO clients (name, email, phone) VALUES (:name, :email, :phone)");
            $result = $stmt->execute([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone
            ]);
            if ($result) {
                $this->id = (int)$pdo->lastInsertId();
            }
            return $result;
        }
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM clients WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
