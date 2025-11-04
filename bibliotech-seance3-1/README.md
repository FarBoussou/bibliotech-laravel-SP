# BiblioTech - Documentation du Projet

## Description
BiblioTech est une application de gestion de bibliothèque développée avec Laravel. Elle permet aux utilisateurs de consulter, ajouter, modifier et supprimer des livres dans une base de données SQLite. Ce projet est conçu pour aider les étudiants en BTS SIO SLAM à maîtriser les concepts de développement web moderne.

## Structure du Projet
Le projet est organisé comme suit :

- **app/** : Contient la logique de l'application.
  - **Http/Controllers/** : Contrôleurs pour gérer les requêtes.
    - `AccueilController.php` : Gère la page d'accueil.
    - `LivreController.php` : Gère les opérations CRUD pour les livres.
  - **Models/** : Modèles Eloquent pour interagir avec la base de données.
    - `Livre.php` : Modèle représentant la table des livres.
  - **Services/** : Prévu pour des services métier futurs.

- **bootstrap/** : Contient le fichier d'initialisation de l'application.
  - `app.php` : Point d'entrée de l'application Laravel.

- **config/** : Fichiers de configuration de l'application.

- **database/** : Contient la base de données et les migrations.
  - `database.sqlite` : Base de données SQLite.
  - **migrations/** : Fichiers de migration pour créer les tables.
    - `2025_10_01_000000_create_livres_table.php` : Migration pour la table des livres.
  - **seeders/** : Fichiers pour peupler la base de données.
    - `LivreSeeder.php` : Seeder pour les livres.

- **public/** : Point d'entrée de l'application web.
  - `index.php` : Gère les requêtes HTTP.

- **resources/** : Contient les vues et les assets.
  - **views/** : Templates Blade pour les différentes pages.
    - **layouts/** : Layouts de l'application.
      - `app.blade.php` : Layout principal.
    - **livres/** : Vues spécifiques aux livres.
      - `index.blade.php` : Liste des livres.
      - `create.blade.php` : Formulaire pour créer un livre.
      - `edit.blade.php` : Formulaire pour modifier un livre.
      - `show.blade.php` : Détails d'un livre.
      - `_form.blade.php` : Formulaire réutilisable.
    - **components/** : Composants Blade réutilisables.
      - `livre-card.blade.php` : Carte de livre.
    - `welcome.blade.php` : Page d'accueil.

- **routes/** : Définit les routes de l'application.
  - `web.php` : Routes web.

- **scripts/** : Scripts pour l'installation et le démarrage.
  - `install.sh` : Installation automatique.
  - `start.sh` : Démarrage du serveur.
  - `diagnostic.sh` : Diagnostic des erreurs.

- **tests/** : Contient les tests fonctionnels.
  - **Feature/** : Tests des fonctionnalités.
    - `LivreCrudTest.php` : Tests pour les opérations CRUD sur les livres.

- **.env.example** : Exemple de configuration d'environnement.

- **artisan** : Outil en ligne de commande de Laravel.

- **composer.json** : Dépendances PHP du projet.

## Installation
Pour installer et exécuter le projet, suivez ces étapes :

1. Clonez le repository :
   ```
   git clone <url-du-repository>
   cd bibliotech-seance3
   ```

2. Installez les dépendances :
   ```
   composer install
   ```

3. Configurez l'environnement :
   ```
   cp .env.example .env
   php artisan key:generate
   ```

4. Créez la base de données SQLite :
   ```
   touch database/database.sqlite
   ```

5. Exécutez les migrations :
   ```
   php artisan migrate
   ```

6. Démarrez le serveur :
   ```
   php artisan serve
   ```

Accédez à l'application à l'adresse : [http://localhost:8000](http://localhost:8000)

## Contribuer
Pour contribuer au projet, veuillez suivre ces étapes :

1. Forkez le projet.
2. Créez une branche pour votre fonctionnalité.
3. Commitez vos changements.
4. Poussez vers votre branche.
5. Ouvrez une Pull Request.

## Licence
Ce projet est sous licence Creative Commons BY-SA 3.0. Voir le fichier LICENSE pour plus de détails.