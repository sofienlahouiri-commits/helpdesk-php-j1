<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    // Créer un ticket
    public function createTicket(
        string $title,
        string $description,
        User $creator
    ): Ticket {
        if (trim($title) === '') {
            throw new \InvalidArgumentException("Le titre ne peut pas être vide.");
        }

        if (trim($description) === '') {
            throw new \InvalidArgumentException("La description ne peut pas être vide.");
        }

        // Générer un nouvel identifiant
        $tickets = $this->repository->findAll();
        $id = 1;

        foreach ($tickets as $ticket) {
            if ($ticket->getId() >= $id) {
                $id = $ticket->getId() + 1;
            }
        }

        $newTicket = new Ticket(
            $id,
            $title,
            $description,
            'normale',
            'ouvert',
            $creator
        );

        return $this->repository->save($newTicket);
    }

    // Consulter un ticket
    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new \RuntimeException("Le ticket demandé n'existe pas.");
        }

        return $ticket;
    }

    // Consulter tous les tickets
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    // Fermer un ticket
    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new \RuntimeException("Ce ticket est déjà fermé.");
        }

        $ticket->close();

        return $ticket;
    }

    // Supprimer un ticket
    public function deleteTicket(int $id): bool
    {
        $this->getTicket($id);

        return $this->repository->delete($id);
    }
}
