<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Kreait\Firebase\Factory;

// ===================================================
// 🔹 Authentification : inscription + connexion
// ===================================================

// ➕ Inscription
Route::post('/register', function (Request $request) {
    $request->validate([
        'firstname' => 'required|string|max:100',
        'lastname' => 'required|string|max:100',
        'gender' => 'required|in:Homme,Femme',
        'email' => 'required|string|email|unique:users',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'password' => 'required|string|min:6',
    ]);

    $user = User::create([
        'firstname' => $request->firstname,
        'lastname' => $request->lastname,
        'gender' => $request->gender,
        'email' => $request->email,
        'address' => $request->address,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'role' => 'client', // Par défaut client
    ]);

    // Sauvegarde dans Firestore
    $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
    $firestore = $firebase->createFirestore()->database();
    $firestore->collection('users')->document((string)$user->id)->set([
        'firstname' => $user->firstname,
        'lastname' => $user->lastname,
        'gender' => $user->gender,
        'email' => $user->email,
        'address' => $user->address,
        'phone' => $user->phone,
        'role' => $user->role,
        'created_at' => now()->toDateTimeString(),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Inscription réussie ✅',
        'token' => $token,
        'user' => $user,
    ]);
});

// 🔑 Connexion
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages(['email' => ['Identifiants invalides.']]);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Connexion réussie ✅',
        'token' => $token,
        'user' => $user,
    ]);
});





// ===================================================
// 🔐 Routes protégées avec Sanctum
// ===================================================

Route::middleware('auth:sanctum')->group(function () {


    // 🔄 Mettre à jour le profil utilisateur
    Route::put('/profile/update', function (Request $request) {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => '⛔ Utilisateur non authentifié.'], 401);
        }

        $request->validate([
            'firstname' => 'sometimes|string|max:100',
            'lastname' => 'sometimes|string|max:100',
            'address' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'password' => 'sometimes|string|min:6',
        ]);

        $user->update([
            'firstname' => $request->firstname ?? $user->firstname,
            'lastname' => $request->lastname ?? $user->lastname,
            'address' => $request->address ?? $user->address,
            'phone' => $request->phone ?? $user->phone,
            'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
        ]);

        $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $firestore = $firebase->createFirestore()->database();

        $firestore->collection('users')->document((string)$user->id)->set([
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'address' => $user->address,
            'phone' => $user->phone,
            'updated_at' => now()->toDateTimeString(),
        ], ['merge' => true]);

        return response()->json([
            'message' => '✅ Profil mis à jour avec succès',
            'user' => $user,
        ]);
    });
    

    // ===================================================
    // 👀 Tous les utilisateurs peuvent voir les produits
    // ===================================================
    Route::get('/products', function () {
        $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $firestore = $firebase->createFirestore()->database();

        $products = $firestore->collection('products')->documents();
        $list = [];
        foreach ($products as $product) {
            $list[] = array_merge(['id' => $product->id()], $product->data());
        }
        return response()->json($list);
    });

    // ===================================================
    // 🛍️ Tous les utilisateurs (clients + admins) peuvent passer commande
    // ===================================================
    Route::post('/orders', function (Request $request) {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'total' => 'required|numeric|min:0',
        ]);

        $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $firestore = $firebase->createFirestore()->database();

        $orderData = [
            'user_id' => (string)$request->user()->id,
            'items' => $request->items,
            'total' => (float)$request->total,
            'status' => 'pending',
            'created_at' => now()->toDateTimeString(),
        ];

        $order = $firestore->collection('orders')->add($orderData);

        return response()->json([
            'message' => '🧾 Commande créée avec succès',
            'id' => $order->id(),
            'order' => $orderData
        ]);
    });

    // ===================================================
    // 🧑‍💼 Middleware pour routes réservées à l'admin
    // ===================================================
    Route::middleware('admin')->group(function () {

        // ➕ Ajouter un produit
        Route::post('/products', function (Request $request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'description' => 'required|string',
                'category' => 'required|string|max:100',
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // ✅ 1️⃣ Upload de l’image dans XAMPP (public/uploads/products)
              $imageUrl = null;
              if ($request->hasFile('image')) {
                 $image = $request->file('image');
                 $imageName = time().'_'.$image->getClientOriginalName();
                 $image->move(public_path('uploads/products'), $imageName);
                 $imageUrl = url(path: 'uploads/products/'.$imageName);
            }

            $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
            $firestore = $firebase->createFirestore()->database();

            $data = [
                'name' => $request->name,
                'price' => (float)$request->price,
                'description' => $request->description,
                'category' => $request->category,
                'image_url' =>  $imageUrl,
                'created_at' => now()->toDateTimeString(),
            ];

            $product = $firestore->collection('products')->add($data);

            return response()->json([
                'message' => '✅ Produit ajouté avec succès',
                'id' => $product->id(),
                'product' => $data
            ]);
        });

        // ✏️ Modifier un produit
        Route::put('/products/{id}', function (Request $request, $id) {
            
            $request->validate([
              'name' => 'nullable|string|max:255',
              'price' => 'nullable|numeric|min:0',
              'description' => 'nullable|string',
              'category' => 'nullable|string|max:100',
              'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);
            
            
            $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
            $firestore = $firebase->createFirestore()->database();

            // ✅ Upload d’une nouvelle image (si changée)
           $imageUrl = $request->image_url ?? null;
           if ($request->hasFile('image')) {
              $image = $request->file('image');
              $imageName = time().'_'.$image->getClientOriginalName();
              $image->move(public_path('uploads/products'), $imageName);
              $imageUrl = url('uploads/products/'.$imageName);
            }


            $data = array_filter([
                'name' => $request->name,
                'price' => $request->price,
                'description' => $request->description,
                'category' => $request->category,
                'image_url' => $imageUrl,
            ]);

            $firestore->collection('products')->document($id)->set($data, ['merge' => true]);

            return response()->json([
                'message' => '✅ Produit mis à jour avec succès',
                'updated_data' => $data
            ]);
        });

        // 🗑️ Supprimer un produit
        Route::delete('/products/{id}', function ($id) {
            $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
            $firestore = $firebase->createFirestore()->database();

            $firestore->collection('products')->document($id)->delete();

            return response()->json(['message' => '🗑️ Produit supprimé avec succès']);
        });

        // 👀 Voir toutes les commandes (admin)
        Route::get('/orders', function () {
            $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
            $firestore = $firebase->createFirestore()->database();

            $orders = $firestore->collection('orders')->documents();
            $list = [];
            foreach ($orders as $order) {
                $list[] = array_merge(['id' => $order->id()], $order->data());
            }

            return response()->json($list);
        });
    });
});


// ==================== 🛍️ COMMANDES CLIENT ====================

// ✅ Protéger toutes les routes avec auth:sanctum
Route::middleware('auth:sanctum')->group(function () {

    // ➕ Passer une commande
    Route::post('/orders', function (Request $request) {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => '⛔ Utilisateur non authentifié.'], 401);
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $firestore = $firebase->createFirestore()->database();

        $orderData = [
            'user_id' => (string)$user->id,
            'items' => $request->items,
            'total' => (float)$request->total,
            'status' => 'pending',
            'created_at' => now()->toDateTimeString(),
        ];

        $order = $firestore->collection('orders')->add($orderData);

        return response()->json([
            'message' => '🧾 Commande créée avec succès',
            'id' => $order->id(),
            'order' => $orderData,
        ]);
    });

    // 👀 Voir toutes les commandes de l’utilisateur connecté
    Route::get('/my-orders', function (Request $request) {
        $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $firestore = $firebase->createFirestore()->database();

        $orders = $firestore->collection('orders')
            ->where('user_id', '=', (string)$request->user()->id)
            ->documents();

        $list = [];
        foreach ($orders as $order) {
            $list[] = array_merge(['id' => $order->id()], $order->data());
        }

        return response()->json($list);
    });

    // 📄 Voir les détails d’une commande spécifique (si elle appartient à l’utilisateur)
    Route::get('/orders/{id}', function (Request $request, $id) {
        $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $firestore = $firebase->createFirestore()->database();

        $orderRef = $firestore->collection('orders')->document($id);
        $snapshot = $orderRef->snapshot();

        if (!$snapshot->exists()) {
            return response()->json(['message' => '❌ Commande introuvable'], 404);
        }

        $order = $snapshot->data();

        // Vérifier que la commande appartient à l'utilisateur connecté
        if ($order['user_id'] !== (string)$request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => '⛔ Accès refusé'], 403);
        }

        return response()->json([
            'id' => $snapshot->id(),
            'order' => $order,
        ]);
    });

    // 💳 Simuler le paiement d’une commande (client)
    Route::put('/orders/{id}/pay', function (Request $request, $id) {
    $user = $request->user();

    $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
    $firestore = $firebase->createFirestore()->database();

    $orderRef = $firestore->collection('orders')->document($id);
    $snapshot = $orderRef->snapshot();

    if (!$snapshot->exists()) {
        return response()->json(['message' => '❌ Commande introuvable'], 404);
    }

    $order = $snapshot->data();

    // Vérifier que la commande appartient à l’utilisateur connecté
    if ($order['user_id'] !== (string)$user->id && $user->role !== 'admin') {
        return response()->json(['message' => '⛔ Accès refusé'], 403);
    }

    // Vérifier si déjà payée
    if (!empty($order['payment_status']) && $order['payment_status'] === 'paid') {
        return response()->json(['message' => '✅ Cette commande est déjà payée.']);
    }

    // Mettre à jour le statut de paiement
    $orderRef->set([
        'payment_status' => 'paid',
        'paid_at' => now()->toDateTimeString()
    ], ['merge' => true]);

    return response()->json([
        'message' => '💳 Paiement simulé avec succès',
        'order_id' => $id,
        'payment_status' => 'paid'
    ]);
    });

    // 📜 Voir l'historique des commandes livrées (client)
    Route::get('/my-orders/history', function (Request $request) {
    $user = $request->user();

    $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
    $firestore = $firebase->createFirestore()->database();

    $orders = $firestore->collection('orders')
        ->where('user_id', '=', (string)$user->id)
        ->where('status', '=', 'delivered')
        ->documents();

    $history = [];
    foreach ($orders as $order) {
        $history[] = array_merge(['id' => $order->id()], $order->data());
    }

    return response()->json([
        'message' => '📦 Historique des commandes livrées',
        'orders' => $history
    ]);
    });


});

// ==================== 🧑‍💼 ROUTES ADMIN ====================
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    // 👀 Voir toutes les commandes
    Route::get('/admin/orders', function () {
    $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
    $firestore = $firebase->createFirestore()->database();

    $ordersSnapshot = $firestore->collection('orders')->documents();
    $usersCollection = $firestore->collection('users');

    $orders = [];

    foreach ($ordersSnapshot as $orderDoc) {
        $orderData = $orderDoc->data();
        $orderData['id'] = $orderDoc->id();

        // Récupérer les infos utilisateur
        if (isset($orderData['user_id'])) {
            $userDoc = $usersCollection->document($orderData['user_id'])->snapshot();
            if ($userDoc->exists()) {
                $orderData['user'] = $userDoc->data();
            }
        }

        $orders[] = $orderData;
    }

    return response()->json($orders);
});


    // 🔄 Mettre à jour le statut d'une commande
    Route::put('/admin/orders/{id}/status', function (Request $request, $id) {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered'
        ]);

        $firebase = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
        $firestore = $firebase->createFirestore()->database();

        $orderRef = $firestore->collection('orders')->document($id);
        $snapshot = $orderRef->snapshot();

        if (!$snapshot->exists()) {
            return response()->json(['message' => '❌ Commande introuvable'], 404);
        }

        $order = $snapshot->data();

        // 🔒 Vérifie que la commande est payée avant de changer le statut
        if (empty($order['payment_status']) || $order['payment_status'] !== 'paid') {
            return response()->json(['message' => '⚠️ Impossible de modifier le statut : commande non payée.'], 403);
        }

        // 🔁 Mise à jour du statut
        $orderRef->set([
            'status' => $request->status,
            'updated_at' => now()->toDateTimeString()
        ], ['merge' => true]);

        return response()->json([
            'message' => '✅ Statut mis à jour avec succès',
            'order_id' => $id,
            'new_status' => $request->status
        ]);
    });

    Route::get('/admin/users', function (Request $request) {
            $users = User::select('id', 'firstname', 'lastname', 'gender', 'email', 'address', 'phone', 'role')
                        ->orderBy('id', 'desc')
                        ->get();

            return response()->json($users);
        });
});

