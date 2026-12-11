# Arène PHP

**Nom :** Libert Théo

## Exercices terminés

- [x] Exo 1 : Créer la base arene et centraliser la connexion
- [x] Exo 2 : Afficher la liste des personnages depuis la base
- [x] Exo 3 : Enregistrer le formulaire de création en base (INSERT)
- [x] Exo 4 : Ajouter un bouton de suppression (DELETE)
- [x] Exo 5 : Lancer un combat depuis la base et compter les victoires

## Bonus réalisés

- [x] Modifier un personnage (modifier.php : formulaire pré-rempli, puis UPDATE)
- [ ] Historique des combats (table combats + page historique.php avec les noms)
- [x] Classement (classement.php : tri par victoires décroissantes, top 3 mis en valeur)
- [x] Rendu soigné (partiel : CSS commun fait, couleurs par classe et journal de combat pas faits)

## Règles choisies (exo 3)

- Nom : 3 à 20 caractères (unique).
- Classe : Guerrier ou Mage.
- Attaque et défense choisies par l'utilisateur (chacune entre 0 et 20), total exactement 20.
- PV fixés selon la classe : guerrier = 120, mage = 80.

**Pourquoi :** attaque et défense libres pour que chaque personnage soit différent (sinon tous les combats se ressemblent), PV fixés par la classe pour que le guerrier soit plus résistant que le mage.

## Difficultés rencontrées

Pour l'exercice 5, j'ai eu du mal avec les classes Guerrier et Mage, qui reprennent tout ce que fait Personnage. J'ai eu l'impression que ça faisait partie d'un cours que nous n'avons pas vu car je ne l'ai trouvé dans aucun des cours qui ont été envoyés.

J'ai donc cherché sur internet pour comprendre comment ça marche, puis j'ai écrit les deux classes à partir de ça. Le combat fonctionne, mais je ne suis pas sûr d'avoir tout compris sur cette partie.