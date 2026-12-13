# Revue de sécurité et robustesse — TP5

## 1. Vérifications de sécurité

| Vérification | Résultat |
|---|---|
| Requêtes SQL préparées avec PDO | Conforme |
| Protection contre les injections SQL | Conforme |
| Échappement HTML avec htmlspecialchars | Conforme |
| Validation des champs obligatoires côté serveur | Conforme |
| Validation des priorités autorisées | Conforme |
| Validation des statuts autorisés | Conforme |
| Gestion des erreurs sans afficher les détails techniques | Conforme |
| Informations de connexion non exposées à l'utilisateur | Conforme |
| Mots de passe protégés avec password_hash et password_verify | Conforme |
| Pages privées protégées par authentification | Conforme |
| Protection CSRF sur les formulaires concernés | Conforme |

## 2. Tests effectués

- Création d'un ticket contenant une apostrophe : réussie.
- Tentative d'injection SQL : refusée.
- Vérification du contenu HTML : les balises sont conservées comme texte et ne sont pas exécutées.
- Description trop courte : refusée.
- Accès non autorisé à un ticket : refusé.
- Vérification des rôles utilisateur, technicien et administrateur : réussie.
- Faux jeton CSRF : refusé.
- Jeton CSRF valide : accepté.
- Vérification syntaxique de tous les fichiers PHP : aucune erreur détectée.

## 3. Corrections réalisées

- Validation des statuts autorisés dans SqlTicketService.
- Protection de la page de modification lorsqu'un ticket est inexistant.
- Affichage d'un message d'erreur contrôlé au lieu d'avertissements PHP.
- Ajout d'une page de détail sécurisée pour les tickets.

## 4. Limites connues

- Les tests de sécurité ont été réalisés dans un environnement local.
- Une vérification complémentaire sera nécessaire avant une mise en production.
- La configuration du serveur devra également être sécurisée en environnement réel.

## 5. Conclusion

Les principaux contrôles de sécurité et de robustesse ont été effectués.

Les tests réalisés sont concluants. L'application utilise des requêtes préparées, contrôle les accès, valide les données et protège les formulaires concernés contre les attaques CSRF.