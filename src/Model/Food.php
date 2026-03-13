<?php
declare(strict_types=1);

namespace App\Model;

use DateTime;

class Food
{
    private ?int $id = null;
    private string $nom;
    private float $prix;
    private string $categorie;
    private ?string $description = null;
    private ?DateTime $createdAt = null;

    public function __construct(
        string $nom,
        float $prix,
        string $categorie,
        ?string $description = null
    ) {
        $this->nom = $nom;
        $this->prix = $prix;
        $this->categorie = $categorie;
        $this->description = $description;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function getCategorie(): string
    {
        return $this->categorie;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setCreatedAt(?DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
}
