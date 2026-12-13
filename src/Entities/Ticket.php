<?php

namespace App\Entities;

use InvalidArgumentException;

use App\Contract\NotifiableInterface;

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Ticket implements NotifiableInterface
{
    // Propriétés du ticket
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    // Relations avec les autres classes
    private User $creator;
    private ?Technician $assignedTechnician;
    private array $comments;

    // Constructeur
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;

        $this->assignedTechnician = null;
        $this->comments = [];

        $this->changeTitle($title);
        $this->changePriority($priority);

        $allowedStatuses = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException("Etat invalide.");
        }

        $this->status = $status;
    }

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
{
    return $this->title;
}

public function getDescription(): string
{
    return $this->description;
}

public function getUserId(): int
{
    return $this->creator->getId();
}

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // Message de notification
public function getNotificationMessage(): string
{
    return "Le ticket #" . $this->id . " \"" . $this->title . "\" est actuellement " . $this->status . ".";
}

    public function getCreator(): User
    {
        return $this->creator;
    }

    // Gestion du technicien
    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    // Gestion des commentaires
    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    // Modifier le titre
    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) == '') {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }

        $this->title = trim($newTitle);
    }

    // Modifier la priorité
    public function changePriority(string $newPriority): void
    {
        $allowedPriorities = ['basse', 'normale', 'haute', 'critique'];

        if (!in_array($newPriority, $allowedPriorities, true)) {
            throw new InvalidArgumentException("Priorite invalide.");
        }

        $this->priority = $newPriority;
    }

    // Fermer le ticket
    public function close(): void
    {
        $this->status = "ferme";
    }

    // Afficher le ticket
    public function display(): void
    {
        echo "Identifiant : " . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "Etat : " . $this->status . PHP_EOL;

        echo "Créateur : " . $this->creator->getName() . PHP_EOL;

        if ($this->assignedTechnician == null) {
            echo "Technicien : Aucun" . PHP_EOL;
        } else {
            echo "Technicien : " . $this->assignedTechnician->getName() . PHP_EOL;
        }

        echo "Commentaires :" . PHP_EOL;

        foreach ($this->comments as $comment) {
            echo "- " . $comment->getContent() . PHP_EOL;
        }
    }
}
