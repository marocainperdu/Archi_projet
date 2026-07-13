<?php

namespace App\Model\Entity;

class Article
{
    public function __construct(
        public ?int $id,
        public string $titre,
        public string $contenu,
        public ?string $dateCreation,
        public ?string $dateModification,
        public int $categorieId,
        public ?string $categorieLibelle = null,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            $row['titre'],
            $row['contenu'],
            $row['dateCreation'] ?? null,
            $row['dateModification'] ?? null,
            (int) $row['categorie'],
            $row['categorieLibelle'] ?? null,
        );
    }

    public function excerpt(int $length = 200): string
    {
        $plain = strip_tags($this->contenu);
        return mb_strlen($plain) > $length ? mb_substr($plain, 0, $length) . '…' : $plain;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'contenu' => $this->contenu,
            'dateCreation' => $this->dateCreation,
            'dateModification' => $this->dateModification,
            'categorieId' => $this->categorieId,
            'categorieLibelle' => $this->categorieLibelle,
        ];
    }
}
