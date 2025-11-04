#!/bin/bash

# Démarre le serveur de l'application Laravel

# Vérifie si le serveur est déjà en cours d'exécution
if lsof -i:8000; then
    echo "Le serveur est déjà en cours d'exécution sur le port 8000."
else
    # Démarre le serveur Laravel
    php artisan serve --host=0.0.0.0 --port=8000
    echo "Le serveur a démarré sur http://localhost:8000"
fi