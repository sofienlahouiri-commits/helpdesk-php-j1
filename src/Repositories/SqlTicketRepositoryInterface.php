<?php

namespace App\Repositories;

use App\Entities\Ticket;

interface SqlTicketRepositoryInterface
{
    public function findAll(): array;

    public function findById(int $id): ?array;

    public function findByUserId(int $userId): array;

    public function create(Ticket $ticket): int;

    public function update(Ticket $ticket): bool;

    public function delete(int $id): bool;
}