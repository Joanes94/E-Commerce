<?php

use Illuminate\Support\Facades\Route;
use Kreait\Firebase\Factory;

Route::get('/', function () {
    return view('welcome');
});

// ✅ Test de connexion à Firebase Firestore
Route::get('/test-firebase', function () {
    try {
        // Connexion à Firebase avec ton fichier de clé
        $firebase = (new Factory)
            ->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));

        // Création d'une instance Firestore
        $firestore = $firebase->createFirestore();
        $database = $firestore->database();

        // Ajout d'un document test
        $database->collection('test')->add([
            'message' => 'Connexion réussie à Firebase depuis Laravel 🚀',
            'timestamp' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => '✅ Connexion Firestore réussie — Document ajouté !',
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => '❌ Erreur de connexion à Firebase',
            'error' => $e->getMessage(),
        ], 500);
    }
});
