# Recette fonctionnelle — TP5

**Date :** 13/12/2026  
**Environnement :** PHP 8.4.28, MySQL 9.7.4, serveur local PHP.

## 1. Scénarios de recette

| Référence | Scénario | Résultat observé | Statut |
|---|---|---|---|
| REC01 | Ouverture de l'application | La page d'accueil s'affiche sans erreur. | PASS |
| REC02 | Consultation des tickets | Les tickets existants apparaissent dans la liste. | PASS |
| REC03 | Création d'un ticket valide | Le ticket « Test recette TP5 » est créé et apparaît dans la liste. | PASS |
| REC04 | Création sans titre | Le formulaire refuse l'envoi lorsque le titre est vide. | PASS |
| REC05 | Consultation du détail | Le titre, la description, la priorité et le statut du ticket sont affichés. | PASS |
| REC06 | Consultation d'un ticket inexistant | Un message contrôlé indique que le ticket est introuvable, sans avertissement PHP. | PASS |
| REC07 | Modification du statut | Le statut du ticket passe à « En cours » et la modification est enregistrée en base. | PASS |
| REC08 | Accès sans authentification | Après déconnexion, l'accès à la liste des tickets redirige vers la connexion. | PASS |

## 2. Données de test

Ticket utilisé pour les vérifications :

- Identifiant : 32
- Titre : Test recette TP5
- Description : Vérification de la création d'un ticket
- Priorité : normale
- Statut initial : ouvert
- Statut après modification : en cours

La modification du statut a été vérifiée dans MySQL : la valeur enregistrée est `in_progress`.

## 3. Anomalies détectées et corrections

### Anomalie 1 — Page de détail absente

- **Problème :** aucune page dédiée à la consultation détaillée d'un ticket.
- **Correction :** création de `public/ticket.php`.
- **Résultat :** les informations du ticket sont affichées correctement.

### Anomalie 2 — Ticket inexistant lors de la modification

- **Problème :** des avertissements PHP apparaissaient lorsque l'identifiant du ticket n'existait pas.
- **Correction :** initialisation et vérification du ticket avant l'affichage du formulaire.
- **Résultat :** un message d'erreur contrôlé est affiché.

### Anomalie 3 — Modification du statut indisponible

- **Problème :** le formulaire de modification ne permettait pas de changer le statut.
- **Correction :** ajout d'un champ de sélection et validation des statuts autorisés dans le service.
- **Résultat :** le statut est correctement modifié et enregistré en base.

## 4. Conclusion

Les huit scénarios de recette ont été exécutés avec succès.

Les anomalies identifiées ont été corrigées et les principales fonctionnalités de gestion des tickets ont été vérifiées dans l'interface et dans la base de données.