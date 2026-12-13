<?php

namespace App\Entities;

use App\Contract\NotifiableInterface;

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Comment implements NotifiableInterface
{
    // Propriétés privées
    private int $id;
    private string $content;
    private User $author;
    private int $ticketId;

    // Constructeur
    public function __construct(int $id, string $content, User $author, int $ticketId)
{
    $this->id = $id;
    $this->content = $content;
    $this->author = $author;
    $this->ticketId = $ticketId;
}
    // Récupérer l'identifiant
    public function getId(): int
    {
        return $this->id;
    }

    // Récupérer le contenu
    public function getContent(): string
    {
        return $this->content;
    }

    // Récupérer l'auteur
    public function getAuthor(): User
    {
        return $this->author;
    }

    // Message de notification
public function getNotificationMessage(): string
{
    return "Un nouveau commentaire a ete ajoute au ticket #" . $this->ticketId . ".";
}
}
