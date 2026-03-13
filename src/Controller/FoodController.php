<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\FoodRepository;

class FoodController
{
    private FoodRepository $repo;

    public function __construct()
    {
        $this->repo = new FoodRepository();
    }

    public function index(): void
    {
        $foods = $this->repo->findAll();
        $this->render('foods/index', ['foods' => $foods]);
    }

    public function show(int $id): void
    {
        $food = $this->repo->find($id);

        if (!$food) {
            throw new \Exception('Plat introuvable');
        }

        $this->render('foods/show', ['food' => $food]);
    }

    public function create(): void
    {
        $this->render('foods/create');
    }

    public function store(): void
    {
        $nom = trim($_POST['nom'] ?? '');
        $prix = (float) ($_POST['prix'] ?? 0);
        $categorie = trim($_POST['categorie'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($nom === '' || $categorie === '' || $prix <= 0) {
            throw new \Exception('Formulaire invalide');
        }

        $stmt = $this->repo->getPdo()->prepare(
            'INSERT INTO foods (nom, prix, categorie, description) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nom, $prix, $categorie, $description !== '' ? $description : null]);

        header('Location: /foods');
        exit;
    }

    public function delete(int $id): void
    {
        $this->repo->delete($id);
        header('Location: /foods');
        exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../../View/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../../View/layout.php';
    }
}
