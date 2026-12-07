
# Modélisation du projet Helpdesk

## 1. Objet Ticket

Un ticket représente une demande d'assistance envoyée par un collaborateur au service informatique.

### Propriétés possible

| Propriété | Description |

| id | Identifiant unique du ticket |
| titre | Titre de la demande |
| description | Détail du problème rencontré |
| priorite | Niveau d'urgence du ticket |
| etat | État actuel du ticket |
| dateCreation | Date de création du ticket |

### Comportements possible

- afficher() : afficher les informations du ticket.
- modifierTitre() : modifier le titre du ticket.
- changerPriorite() : modifier la priorité du ticket.
- changerEtat() : modifier l'état du ticket.

## 2. Objet Utilisateur

Un utilisateur représente un collaborateur qui peut envoyer une demande au service informatique.

### Propriétés possible 

| Propriété | Description |

| id | Identifiant unique de l'utilisateur |
| nom | Nom du collaborateur |
| prenom | Prénom du collaborateur |
| email | Adresse e-mail du collaborateur |

### Comportements possible 

- afficherInformations() : afficher les informations de l'utilisateur.
- modifierEmail() : modifier son adresse e-mail.

