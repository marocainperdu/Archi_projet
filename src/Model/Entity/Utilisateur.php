<?php

namespace App\Model\Entity;

class Utilisateur
{
    public const ROLE_EDITEUR = 'EDITEUR';
    public const ROLE_ADMINISTRATEUR = 'ADMINISTRATEUR';

    public function __construct(
        public ?int $id,
        public string $nom,
        public string $prenom,
        public string $login,
        public string $motDePasse,
        public string $role,
        public ?string $dateCreation = null,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            $row['nom'],
            $row['prenom'],
            $row['login'],
            $row['motDePasse'],
            $row['role'],
            $row['dateCreation'] ?? null,
        );
    }

    public function isAdministrateur(): bool
    {
        return $this->role === self::ROLE_ADMINISTRATEUR;
    }
}
