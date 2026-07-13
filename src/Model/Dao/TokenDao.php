<?php

namespace App\Model\Dao;

use App\Model\Database;
use PDO;

class TokenDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM Token ORDER BY dateCreation DESC');
        return $stmt->fetchAll();
    }

    public function isValid(string $valeur): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM Token WHERE valeur = ? AND actif = 1');
        $stmt->execute([$valeur]);
        return (bool) $stmt->fetch();
    }

    public function create(string $description, int $creePar): string
    {
        $valeur = bin2hex(random_bytes(32));
        $stmt = $this->pdo->prepare(
            'INSERT INTO Token (valeur, description, creePar) VALUES (?, ?, ?)'
        );
        $stmt->execute([$valeur, $description, $creePar]);
        return $valeur;
    }

    public function revoke(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE Token SET actif = 0 WHERE id = ?');
        $stmt->execute([$id]);
    }
}
