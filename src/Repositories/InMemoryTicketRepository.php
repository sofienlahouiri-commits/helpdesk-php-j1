<?php

namespace App\Repositories;

use App\Entities\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    // Tableau qui stocke les tickets
    private array $tickets = [];

    // Enregistrer un ticket
    public function save(Ticket $ticket): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    // Rechercher un ticket par son identifiant
    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    // Récupérer tous les tickets
    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    // Supprimer un ticket
    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}