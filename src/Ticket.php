
<?php

class Ticket
{
    public int $id;
    public string $title;
    public string $description;
    public string $priority;
    public string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
    }

    // Afficher les informations du ticket
    public function display(): void
    {
        echo "Identifiant : " . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "État : " . $this->status . PHP_EOL;
    }

    // Modifier le titre du ticket
    public function changeTitle(string $newTitle): void
    {
        $this->title = $newTitle;
    }

    // Modifier la priorité du ticket
    public function changePriority(string $newPriority): void
    {
        $this->priority = $newPriority;
    }

    // Fermer le ticket
    public function close(): void
    {
        $this->status = "Fermé";
    }
}
