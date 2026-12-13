<?php

namespace App\Entities;

abstract class User
{
    // Propriétés communes
    protected int $id;
    protected string $name;
    protected string $email;

    // Constructeur
    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    // Nom d'affichage
    public function getDisplayName(): string
    {
        return $this->name;
    }

    // Chaque enfant doit définir son rôle
    abstract public function getRole(): string;
}
