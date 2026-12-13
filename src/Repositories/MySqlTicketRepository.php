<?php

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Ticket;
use PDO;

class MySqlTicketRepository implements SqlTicketRepositoryInterface
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::getConnection();
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM tickets ORDER BY created_at DESC";
        $stmt = $this->connection->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM tickets WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['id' => $id]);

        $ticket = $stmt->fetch();

        return $ticket ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $sql = "SELECT * FROM tickets WHERE user_id = :user_id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function create(Ticket $ticket): int
    {
        $sql = "INSERT INTO tickets
                (title, description, priority, status, user_id)
                VALUES
                (:title, :description, :priority, :status, :user_id)";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $this->convertPriorityToDatabase($ticket->getPriority()),
            'status' => $this->convertStatusToDatabase($ticket->getStatus()),
            'user_id' => $ticket->getUserId()
        ]);

        return (int) $this->connection->lastInsertId();
    }

    public function update(Ticket $ticket): bool
    {
        $sql = "UPDATE tickets
                SET title = :title,
                    description = :description,
                    priority = :priority,
                    status = :status
                WHERE id = :id";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $this->convertPriorityToDatabase($ticket->getPriority()),
            'status' => $this->convertStatusToDatabase($ticket->getStatus()),
            'id' => $ticket->getId()
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM tickets WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function convertPriorityToDatabase(string $priority): string
    {
        $priorities = [
            'basse' => 'low',
            'normale' => 'normal',
            'haute' => 'high',
            'critique' => 'urgent'
        ];

        return $priorities[$priority] ?? 'normal';
    }

    private function convertStatusToDatabase(string $status): string
    {
        $statuses = [
            'ouvert' => 'open',
            'en_cours' => 'in_progress',
            'ferme' => 'closed'
        ];

        return $statuses[$status] ?? 'open';
    }
}