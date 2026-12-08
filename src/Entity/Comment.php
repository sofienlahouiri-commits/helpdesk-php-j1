
<?php

class Comment
{
    // Propriétés privées
    private int $id;
    private string $content;
    private User $author;

    // Constructeur
    public function __construct(int $id, string $content, User $author)
    {
        $this->id = $id;
        $this->content = $content;
        $this->author = $author;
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
}
