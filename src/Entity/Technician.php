
<?php

class Technician
{
    // Propriétés privées
    private int $id;
    private string $name;
    private string $email;

    // Constructeur
    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    // Récupérer l'identifiant
    public function getId(): int
    {
        return $this->id;
    }

    // Récupérer le nom
    public function getName(): string
    {
        return $this->name;
    }

    // Récupérer l'adresse email
    public function getEmail(): string
    {
        return $this->email;
    }
}
