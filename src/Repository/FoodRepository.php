<?php
declare(strict_types=1);

namespace App\Repository;

use App\Database;
use App\Model\Food;
use PDO;

class FoodRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPdo(): PDO
    {
        return $this->db->getPdo();
    }

    public function findAll(): array
    {
        $stmt = $this->db->getPdo()->query('SELECT * FROM foods ORDER BY id DESC');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $foods = [];
        foreach ($rows as $row) {
            $foods[] = $this->hydrate($row);
        }

        return $foods;
    }

    public function find(int $id): ?Food
    {
        $stmt = $this->db->getPdo()->prepare('SELECT * FROM foods WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->getPdo()->prepare('DELETE FROM foods WHERE id = ?');
        $stmt->execute([$id]);
    }

    private function hydrate(array $data): Food
    {
        $food = new Food(
            $data['nom'],
            (float) $data['prix'],
            $data['categorie'],
            $data['description'] ?? null
        );

        $food->setId((int) $data['id']);

        if (!empty($data['created_at'])) {
            $food->setCreatedAt(new \DateTime($data['created_at']));
        }

        return $food;
    }
}
