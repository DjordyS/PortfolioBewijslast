<?php

use App\Http\Controllers\Controller;


Route::get('/', [Controller::class, 'index']);

Route::get('/categories/{category}', [Controller::class, 'show']);


Route::get('/Offertes/{offerte}', function ($offerteId) {
  $offertes = [
        'of12872' => [
            'offertenummer' => 'of12872',
            'klant' => 'Van Meer Solutions',
            'bedrag' => 1500.50
        ],
        'of10632' => [
            'offertenummer' => 'of10632',
            'klant' => 'Groene vingers',
            'bedrag' => 1200.00
        ],
        'of28003' => [
            'offertenummer' => 'of28003',
            'klant' => 'Mario\'s pizza',
            'bedrag' => 2500.75
        ],
        'of10891' => [
            'offertenummer' => 'of10891',
            'klant' => 'Blauwwater Consulting',
            'bedrag' => 1750.00
        ]
    ];

    $key = 'of' . $offerteId;


        $offerte = $offertes[$key];

    return view('offerte', compact('offerte'));
});

