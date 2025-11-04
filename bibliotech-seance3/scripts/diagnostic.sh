#!/bin/bash

# Script de diagnostic pour l'application BiblioTech

echo "Démarrage du diagnostic..."

# Vérification de la présence de la base de données
if [ ! -f database/database.sqlite ]; then
    echo "Erreur : La base de données SQLite est manquante."
    exit 1
else
    echo "Base de données trouvée."
fi

# Vérification des migrations
if [ ! -d database/migrations ]; then
    echo "Erreur : Le dossier des migrations est manquant."
    exit 1
else
    echo "Dossier des migrations trouvé."
fi

# Vérification des dépendances PHP
if ! command -v php &> /dev/null; then
    echo "Erreur : PHP n'est pas installé ou n'est pas dans le PATH."
    exit 1
else
    echo "PHP est installé."
fi

# Vérification de l'installation de Composer
if ! command -v composer &> /dev/null; then
    echo "Erreur : Composer n'est pas installé ou n'est pas dans le PATH."
    exit 1
else
    echo "Composer est installé."
fi

# Vérification de l'état du serveur
if ! lsof -i :8000 &> /dev/null; then
    echo "Le serveur n'est pas en cours d'exécution sur le port 8000."
else
    echo "Le serveur est en cours d'exécution sur le port 8000."
fi

echo "Diagnostic terminé."