<?php

namespace App\Model\Dao;

use App\Model\Database;
use App\Model\Entity\Article;
use PDO;

class ArticleDao
{
    private PDO $pdo;

    private const SELECT_WITH_CATEGORIE = '
        SELECT a.*, c.libelle AS categorieLibelle
        FROM Article a
        JOIN Categorie c ON c.id = a.categorie
    ';

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    public function findRecent(int $limit, int $offset): array
    {
        $stmt = $this->pdo->prepare(
            self::SELECT_WITH_CATEGORIE . ' ORDER BY a.dateCreation DESC, a.id DESC LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([Article::class, 'fromRow'], $stmt->fetchAll());
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM Article')->fetchColumn();
    }

    public function find(int $id): ?Article
    {
        $stmt = $this->pdo->prepare(self::SELECT_WITH_CATEGORIE . ' WHERE a.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? Article::fromRow($row) : null;
    }

    public function findByCategorie(int $categorieId, ?int $limit = null, int $offset = 0): array
    {
        $sql = self::SELECT_WITH_CATEGORIE . ' WHERE a.categorie = ? ORDER BY a.dateCreation DESC, a.id DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ? OFFSET ?';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $categorieId, PDO::PARAM_INT);
        if ($limit !== null) {
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return array_map([Article::class, 'fromRow'], $stmt->fetchAll());
    }

    public function countByCategorie(int $categorieId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM Article WHERE categorie = ?');
        $stmt->execute([$categorieId]);
        return (int) $stmt->fetchColumn();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query(self::SELECT_WITH_CATEGORIE . ' ORDER BY a.dateCreation DESC, a.id DESC');
        return array_map([Article::class, 'fromRow'], $stmt->fetchAll());
    }

    public function save(Article $article): int
    {
        if ($article->id === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)'
            );
            $stmt->execute([$article->titre, $article->contenu, $article->categorieId]);
            return (int) $this->pdo->lastInsertId();
        }

        $stmt = $this->pdo->prepare(
            'UPDATE Article SET titre = ?, contenu = ?, categorie = ?, dateModification = NOW() WHERE id = ?'
        );
        $stmt->execute([$article->titre, $article->contenu, $article->categorieId, $article->id]);
        return $article->id;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM Article WHERE id = ?');
        $stmt->execute([$id]);
    }
}
