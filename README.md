# Projet Techtrendz
## Installation
* Faire un fork de ce repository puis faire clone de votre fork
* Vous devez ensuite créer une base de données mysql et importer le fichier bdd_techtrendz.sql.
* La base de données contient déjà un jeu de données avec également deux utilisateurs (un administrateur et un utilisateur) :
    * user@test.com, mot de passe : test (à ne pas utiliser sur un site en production :) )
    * admin@test.com, mot de passe : test (à ne pas utiliser sur un site en production :) )

* Modifiez le fichier lib/config.php en y ajoutant les données de votre base de données.
* Assurez-vous que le site fonctionne en local.

## Contexte
Un prestataire a commencé à mettre en place le site Techtrendz en organisant ses fichiers avec des fonctions (sans POO). Ce site a pour but de permettre aux visiteurs de consulter des articles sur l'actualité tech et de permettre aux administrateurs de poster des articles administrable dans un espace dédié.
### Vidéo de présentation
https://vimeo.com/872461151/7d28ea41e9?share=copy

## L'existant
La navigation permet de voir les pages existantes. Pour la plupart des pages, le code HTML a déjà été ajouté en mode static. Le précédent développeur à commencer à structurer certaines fonctions et ajouté de nombeaux @todo dans le code qu'il faudra terminer.

## Les tâches restantes
1. Front : Terminer la connexion (login.php + lib/user.php)
2. Front : Terminer la création d'un compte utilisateur (inscription.php + lib/user.php).
3. Front : Terminer l'affichage d'un article front (actualite.php + lib/article.php).
4. Front : Terminer l'affichage de la liste des articles (actualites.php + lib/article.php).
5. Front : Terminer l'affichage des trois derniers articles sur la page d'accueil (index.php + lib/article.php).
6. Admin : Terminer l'affichage de la liste des articles avec pagination (admin/articles.php + lib/article.php).
7. Admin : Terminer l'ajout/modification d'un article (lib/article.php).
8. Admin : Terminer la suppression d'un article (lib/article.php).

## Bonus
1. Gérer une pagination côté front sur la page front actualites.php
2. Ajouter la possibilté de filtrer la page actualites.php par catégorie (filtre côté php et non pas js)
3. Gérer la page contact.php, nécessite d'installer sendmail selon l'environnement :
    * https://www.coderanks.com/articles/send-email-from-localhost-php
    * Gérer un mot de passe d'application
4. Ajouter la possibilité pour un utilisateur connecté de pouvoir ajouter un commentaire sur un article (nécessite l'ajout d'une table)

## Mise en route de la version terminée
1. Créer la base `keyce_techtrendz_dev`, importer `bdd_techtrendz.sql` puis `bdd_comments.sql`.
2. Adapter `lib/config.php`.
3. Depuis la racine du projet : `php -S localhost:8000`

### Formulaire de contact (Gmail + sendmail)
1. Activer la validation en deux étapes du compte Google, puis créer un mot de passe d'application.
2. Dans `sendmail.ini` : `smtp_server=smtp.gmail.com`, `smtp_port=587`, `auth_username`, `auth_password` (mot de passe d'application), `force_sender`.
3. Dans `php.ini` : `sendmail_path` vers sendmail avec l'option `-t`.
4. Mettre la même adresse dans `_APP_EMAIL_`. Ne jamais committer le mot de passe.
