
<?php

class Ticket
{
    // Propriétés privées
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    // Constructeur
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->description = $description;

        $this->changeTitle($title);
        $this->changePriority($priority);

        $allowedStatuses = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException("Etat invalide.");
        }

        $this->status = $status;
    }

    // Récupérer l'identifiant
    public function getId(): int
    {
        return $this->id;
    }

    // Récupérer le titre
    public function getTitle(): string
    {
        return $this->title;
    }

    // Récupérer la priorité
    public function getPriority(): string
    {
        return $this->priority;
    }

    // Récupérer l'état
    public function getStatus(): string
    {
        return $this->status;
    }

    // Afficher les informations du ticket
    public function display(): void
    {
        echo "Identifiant : " . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "Etat : " . $this->status . PHP_EOL;
    }

    // Modifier le titre
    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }

        $this->title = trim($newTitle);
    }

    // Modifier la priorité
    public function changePriority(string $newPriority): void
    {
        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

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
}
