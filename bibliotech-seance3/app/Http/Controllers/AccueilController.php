<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index()
    {
        // Logique pour récupérer les statistiques et informations générales
        $statistiques = [
            'totalLivres' => 100, // Exemple de données
            'totalUtilisateurs' => 50,
            'empruntsActifs' => 20,
        ];

        return view('welcome', compact('statistiques'));
    }
}