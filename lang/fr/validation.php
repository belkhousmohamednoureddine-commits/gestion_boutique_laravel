<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'unique' => 'Cette valeur du champ :attribute existe déjà.',
    'exists' => 'La valeur choisie pour :attribute est invalide.',
    'gt' => ['numeric' => 'Le champ :attribute doit être supérieur à :value.'],
    'min' => ['numeric' => 'Le champ :attribute doit être au minimum :min.'],
    'max' => [
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
    ],
    'attributes' => [
        'nom' => 'nom',
        'reference' => 'référence',
        'prix' => 'prix',
        'stock' => 'stock',
        'categorie_id' => 'catégorie',
        'duree_mois' => 'durée (mois)',
        'conditions' => 'conditions',
        'ville' => 'ville',
        'fournisseur_id' => 'fournisseur',
        'prix_achat' => "prix d'achat",
    ],
];
