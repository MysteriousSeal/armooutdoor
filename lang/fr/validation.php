<?php

return [
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    // Ce qu'un envoi de photo peut rencontrer en plus du poids : un fichier
    // qui n'est pas une image, un type refusé, et l'envoi coupé par PHP
    // avant même d'arriver aux règles.
    'dimensions' => 'Le champ :attribute a des dimensions d’image non valides.',
    'file' => 'Le champ :attribute doit être un fichier.',
    'image' => 'Le champ :attribute doit être une image.',
    'mimes' => 'Le champ :attribute doit être un fichier de type : :values.',
    'mimetypes' => 'Le champ :attribute doit être un fichier de type : :values.',
    'uploaded' => 'Le fichier :attribute n’a pas pu être envoyé : il est trop lourd pour le serveur ou l’envoi a été interrompu.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'exists' => 'Le :attribute sélectionné est invalide.',
    'in' => 'Le :attribute sélectionné est invalide.',
    'integer' => 'Le champ :attribute doit être un entier.',
    // Les quatre formes de `max` et `min` : Laravel choisit selon ce qu'il
    // mesure, et celle qui manque sort telle quelle, « validation.max.file »
    // à l'écran. La langue de repli est le français elle aussi et il n'y a
    // pas de lang/en, donc rien ne rattrape une clé absente.
    'max' => [
        'array' => 'Le champ :attribute ne peut pas contenir plus de :max éléments.',
        'file' => 'Le fichier :attribute ne peut pas dépasser :max Ko.',
        'numeric' => 'Le champ :attribute ne peut pas dépasser :max.',
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
    ],
    'min' => [
        'array' => 'Le champ :attribute doit contenir au moins :min éléments.',
        'file' => 'Le fichier :attribute doit faire au moins :min Ko.',
        'numeric' => 'Le champ :attribute doit être au moins :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'required' => 'Le champ :attribute est obligatoire.',
    'required_with' => 'Le champ :attribute est obligatoire lorsque :values est présent.',
    'current_password' => 'Le mot de passe est incorrect.',
    'unique' => 'Cette valeur de :attribute est déjà utilisée.',

    'attributes' => [
        'name' => 'nom',
        'email' => 'e-mail',
        'password' => 'mot de passe',
        'password_confirmation' => 'confirmation du mot de passe',
        'current_password' => 'mot de passe actuel',
        'quantity' => 'quantité',
        'product_id' => 'produit',
        'first_name' => 'prénom',
        'last_name' => 'nom',
        'line1' => 'adresse',
        'line2' => 'complément d’adresse',
        'postal_code' => 'code postal',
        'city' => 'ville',
        'country' => 'pays',
        'phone' => 'téléphone',
        'address_id' => 'adresse',
        'carrier_id' => 'transporteur',
        'relay_point_id' => 'point relais',
        'payment_method' => 'moyen de paiement',
    ],
];
