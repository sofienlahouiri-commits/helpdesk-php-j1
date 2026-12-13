<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Repositories\SqlTicketRepositoryInterface;

class SqlTicketService
{
    public function __construct(
        private SqlTicketRepositoryInterface $repository
    ) {
    }

    // Vérifier que le rôle est autorisé
    private function checkRole(string $role): void
    {
        $allowedRoles = ['user', 'technician', 'admin'];

        if (!in_array($role, $allowedRoles, true)) {
            throw new \RuntimeException(
                "Accès interdit : rôle non autorisé."
            );
        }
    }

    // Consulter tous les tickets
    // Réservé aux administrateurs et techniciens
    public function getAllTickets(
        int $currentUserId,
        string $role
    ): array {
        $this->checkRole($role);

        if ($role !== 'admin' && $role !== 'technician') {
            throw new \RuntimeException(
                "Accès interdit : vous ne pouvez pas consulter tous les tickets."
            );
        }

        return $this->repository->findAll();
    }

    // Consulter un ticket avec vérification des droits
    public function getTicket(
        int $id,
        int $currentUserId,
        string $role
    ): array {
        $this->checkRole($role);

        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new \RuntimeException(
                "Le ticket demandé n'existe pas."
            );
        }

        if (
            $role === 'user' &&
            (int) $ticket['user_id'] !== $currentUserId
        ) {
            throw new \RuntimeException(
                "Accès interdit : vous ne pouvez pas consulter ce ticket."
            );
        }

        return $ticket;
    }

    // Consulter les tickets d'un utilisateur
    public function getTicketsByUser(
        int $userId,
        int $currentUserId,
        string $role
    ): array {
        $this->checkRole($role);

        if (
            $role === 'user' &&
            $currentUserId !== $userId
        ) {
            throw new \RuntimeException(
                "Accès interdit : vous ne pouvez consulter que vos propres tickets."
            );
        }

        return $this->repository->findByUserId($userId);
    }

    // Créer un ticket
    public function createTicket(Ticket $ticket): int
    {
        if (trim($ticket->getTitle()) === '') {
            throw new \InvalidArgumentException(
                "Le titre ne peut pas être vide."
            );
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new \InvalidArgumentException(
                "La description doit contenir au moins 10 caractères."
            );
        }

        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

        if (!in_array($ticket->getPriority(), $allowedPriorities, true)) {
            throw new \InvalidArgumentException(
                "La priorité sélectionnée est invalide."
            );
        }

        return $this->repository->create($ticket);
    }

    // Modifier un ticket avec vérification des droits
    public function updateTicket(
        Ticket $ticket,
        int $currentUserId,
        string $role
    ): bool {
        $this->checkRole($role);

        $this->getTicket(
            $ticket->getId(),
            $currentUserId,
            $role
        );

        if (trim($ticket->getTitle()) === '') {
            throw new \InvalidArgumentException(
                "Le titre ne peut pas être vide."
            );
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new \InvalidArgumentException(
                "La description doit contenir au moins 10 caractères."
            );
        }

        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

        if (!in_array($ticket->getPriority(), $allowedPriorities, true)) {
            throw new \InvalidArgumentException(
                "La priorité sélectionnée est invalide."
            );
        }

        $allowedStatuses = [
            'ouvert',
            'en_cours',
            'ferme'
        ];

        if (!in_array($ticket->getStatus(), $allowedStatuses, true)) {
            throw new \InvalidArgumentException(
                "Le statut sélectionné est invalide."
            );
        }

        return $this->repository->update($ticket);
    }

    // Supprimer un ticket avec vérification des droits
    public function deleteTicket(
        int $id,
        int $currentUserId,
        string $role
    ): bool {
        $this->checkRole($role);

        $this->getTicket($id, $currentUserId, $role);

        return $this->repository->delete($id);
    }
}
