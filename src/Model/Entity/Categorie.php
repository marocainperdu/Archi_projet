<?php

namespace App\Model\Entity;

class Categorie
{
    public function __construct(
        public ?int $id,
        public string $libelle,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self((int) $row['id'], $row['libelle']);
    }
}
