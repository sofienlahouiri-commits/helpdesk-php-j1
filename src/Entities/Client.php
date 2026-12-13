<?php

namespace App\Entities;

class Client extends User
{
    // Définir le rôle du client
    public function getRole(): string
    {
        return 'Client';
    }
}
