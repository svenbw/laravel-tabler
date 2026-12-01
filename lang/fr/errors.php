<?php

return [
    'home' => 'Retour à l\'accueil',
    'codes' => [
        'default' => [
            'title' => 'Une erreur s\'est produite',
            'message' => 'Une erreur s\'est produite. Veuillez réessayer plus tard.',
        ],
        '401' => [
            'title' => 'Vous n\'êtes pas connecté',
            'message' => 'Connectez-vous pour voir cette page.',
        ],
        '403' => [
            'title' => 'Accès refusé',
            'message' => 'Vous n\'avez pas accès à cette page.',
        ],
        '404' => [
            'title' => 'Page introuvable',
            'message' => 'Cette page n\'existe pas.',
        ],
        '405' => [
            'title' => 'Action impossible',
            'message' => 'Cette action n\'est pas possible sur cette page.',
        ],
        '410' => [
            'title' => 'Plus disponible',
            'message' => 'Cette page n\'est plus disponible.',
        ],
        '419' => [
            'title' => 'Page expirée',
            'message' => 'La page est restée ouverte trop longtemps. Revenez en arrière, actualisez la page et réessayez.',
        ],
        '429' => [
            'title' => 'Trop de tentatives',
            'message' => 'Trop de demandes en peu de temps. Veuillez patienter un moment et réessayer.',
        ],
        '500' => [
            'title' => 'Une erreur s\'est produite',
            'message' => 'Une erreur inattendue s\'est produite. Veuillez réessayer plus tard.',
        ],
        '503' => [
            'title' => 'En maintenance',
            'message' => 'Nous travaillons sur l\'application. Veuillez réessayer dans quelques minutes.',
        ],
    ],
];
