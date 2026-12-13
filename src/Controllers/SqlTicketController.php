<?php

namespace App\Controllers;

use App\Services\SqlTicketService;
use App\Entities\Ticket;

class SqlTicketController
{
    public function __construct(
        private SqlTicketService $service
    ) {
    }

    // Récupérer l'utilisateur connecté depuis la session
    private function getCurrentUser(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            throw new \RuntimeException(
                "Vous devez être connecté pour effectuer cette action."
            );
        }

        return $_SESSION['user'];
    }

    // Afficher les tickets accessibles
    public function index(): array
    {
        $user = $this->getCurrentUser();

        if (
            $user['role'] === 'admin' ||
            $user['role'] === 'technician'
        ) {
            return $this->service->getAllTickets(
                (int) $user['id'],
                $user['role']
            );
        }

        return $this->service->getTicketsByUser(
            (int) $user['id'],
            (int) $user['id'],
            $user['role']
        );
    }

    // Afficher un ticket
    public function show(int $id): array
    {
        $user = $this->getCurrentUser();

        return $this->service->getTicket(
            $id,
            (int) $user['id'],
            $user['role']
        );
    }

    // Créer un ticket
    public function store(Ticket $ticket): int
    {
        $user = $this->getCurrentUser();

        if ((int) $ticket->getUserId() !== (int) $user['id']) {
            throw new \RuntimeException(
                "Vous ne pouvez pas créer un ticket au nom d'un autre utilisateur."
            );
        }

        return $this->service->createTicket($ticket);
    }

    // Modifier un ticket
    public function update(Ticket $ticket): bool
    {
        $user = $this->getCurrentUser();

        return $this->service->updateTicket(
            $ticket,
            (int) $user['id'],
            $user['role']
        );
    }

    // Supprimer un ticket
    public function delete(int $id): bool
    {
        $user = $this->getCurrentUser();

        return $this->service->deleteTicket(
            $id,
            (int) $user['id'],
            $user['role']
        );
    }
}
