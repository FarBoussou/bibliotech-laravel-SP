#!/bin/bash

# Script d'installation automatique pour BiblioTech

echo "Démarrage de l'installation de BiblioTech..."

# Vérification de la présence de Composer
if ! command -v composer &> /dev/null
then
    echo "Composer n'est pas installé. Veuillez l'installer avant de continuer."
    exit 1
fi

# Installation des dépendances PHP
echo "Installation des dépendances PHP..."
composer install

# Configuration de l'environnement
if [ ! -f .env ]; then
    echo "Création du fichier .env à partir de .env.example..."
    cp .env.example .env
fi

# Génération de la clé d'application
echo "Génération de la clé d'application..."
php artisan key:generate

# Création de la base de données SQLite si elle n'existe pas
if [ ! -f database/database.sqlite ]; then
    echo "Création de la base de données SQLite..."
    touch database/database.sqlite
fi

# Exécution des migrations
echo "Exécution des migrations..."
php artisan migrate

echo "Installation terminée avec succès ! Vous pouvez maintenant démarrer le serveur avec ./scripts/start.sh."