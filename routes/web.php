<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/chisiamo', function (
    $users = [
        ['name' => 'Giulio Curato', 'role' => 'Direttore Sportivo'],
        ['name' => 'Giuseppe Battaglia', 'role' => 'Presidente'],
        ['name' => 'Michele D\'Apollo', 'role' => 'Public Relations'],
    ]
) {
    return view('chisiamo', ['users' => $users]);
})->name('chisiamo');

Route::get('/chisiamo/detail/{name}', function ($name) {
    $users = [
        ['name' => 'Giulio Curato', 'role' => 'Direttore Sportivo'],
        ['name' => 'Giuseppe Battaglia', 'role' => 'Presidente'],
        ['name' => 'Michele D\'Apollo', 'role' => 'Public Relations'],
    ];
    foreach ($users as $user) {
        if ($name === $user['name']) {
            return view('chisiamo_detail', ['user' => $user]);
        }
    }
})->name('chisiamo.detail');

Route::get('/servizi', function () {
    $servizi = [
        [
            'nome' => 'Consulenza Sportiva',
            'immagine' => 'https://picsum.photos/400/250',
            'descrizione' => 'Offriamo consulenza specializzata per atleti e squadre sportive.',
        ],
        [
            'nome' => 'Organizzazione Eventi',
            'immagine' => 'https://picsum.photos/400/250',
            'descrizione' => 'Organizziamo eventi sportivi di ogni tipo, dalle gare locali ai tornei internazionali.',   
        ],
        [
            'nome' => 'Formazione Atleti',
            'immagine' => 'https://picsum.photos/400/250',
            'descrizione' => 'Programmi di formazione personalizzati per migliorare le performance degli atleti.',
        ],
    ];
    return view('servizi', ['servizi' => $servizi]);
})->name('servizi');