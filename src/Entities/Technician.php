<?php

namespace App\Entities;

class Technician extends User
{
    // Propriété spécifique au technicien
    private string $speciality;

    // Constructeur
    public function __construct(
        int $id,
        string $name,
        string $email,
        string $speciality
    ) {
        parent::__construct($id, $name, $email);
        $this->speciality = $speciality;
    }

    // Récupérer la spécialité
    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    // Définir le rôle du technicien
    public function getRole(): string
    {
        return 'Technicien';
    }
}
