<?php

use Illuminate\Support\Facades\Route;
use App\Models\Bien;
use App\Models\User;
use App\Http\Controllers\Userscontrol;
use Carbon\Carbon;
use App\Models\Notification;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/les_tendances', function () {

    return view('property-details');
})->name('property-details');

Route::get('/index', function () {
    return view('index');
})->name('index');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');




Route::post('/bien/{id}/like-toggle', function(Request $request, $id) {
    $bien = Bien::findOrFail($id);
    $cookieName = 'bien_liked_' . $bien->id;
    $alreadyLiked = $request->cookie($cookieName);

    if ($alreadyLiked) {
        // Si déjà liké, on delike
        $bien->decrement('likes');
        $response = response()->json([
            'success' => true,
            'liked' => false,
            'likes' => $bien->likes
        ])->withoutCookie($cookieName); // supprime le cookie
    } else {
        // Sinon on like
        $bien->increment('likes');
        $response = response()->json([
            'success' => true,
            'liked' => true,
            'likes' => $bien->likes
        ])->cookie($cookieName, true, 60*24*365); // 1 an
    }

    return $response;
});


Route::get('/properties', function () {
     $biens = Bien::where('statut', 'Poster')-> get();
        
    return view('properties', compact('biens'));
})->name('properties');

Route::get('/plus/{bien}', function (Bien $bien){
    return view('plus', compact('bien'));
})->name('plus');

Route::get('/poster', function () {
    return view('poster');
})->name('poster');

Route::get('/login', function () {
    return view('login');
})->name('login');



Route::get('/dashboard', function () {

    $userId = auth()->id();

    // Counts by statut for the current user
    $compter = Bien::where('user_id', $userId)
        ->where('statut', 'En attente de validation')
        ->count();

    $poster = Bien::where('user_id', $userId)
        ->where('statut', 'Poster')
        ->count();

    $occuper = Bien::where('user_id', $userId)
        ->where('statut', 'occuper')
        ->count();

    $tous = Bien::where('user_id', $userId)->count();

    // Group by type de bien and statut
    $biensGroupes = Bien::select('type_bien', DB::raw('count(*) as total'))
        ->where('user_id', $userId)
        ->where('statut', 'poster')
        ->groupBy('type_bien')
        ->get();

    $biensOccuper = Bien::select('type_bien', DB::raw('count(*) as total'))
        ->where('user_id', $userId)
        ->where('statut', 'occuper')
        ->groupBy('type_bien')
        ->get();

    $biensAttente = Bien::select('type_bien', DB::raw('count(*) as total'))
        ->where('user_id', $userId)
        ->where('statut', 'En attente de validation')
        ->groupBy('type_bien')
        ->get();

    // Biens par mois (année en cours) for the current user
    $biensParMois = [];
    for ($m = 1; $m <= 12; $m++) {
        $count = Bien::where('user_id', $userId)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', $m)
            ->count();
        $biensParMois[] = $count;
    }

    $biensattente = Bien::select('type_bien', DB::raw('count(*) as total'))
            ->where('user_id', $userId)
            ->where('statut', 'En attente de validation')
            ->groupBy('type_bien')
            ->get();

        // Biens par mois (année en cours)
        $biensParMois = [];
        for ($m = 1; $m <= 12; $m++) {
            $count = Bien::where('user_id', $userId)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', $m)
                ->count();
            $biensParMois[] = $count;
        }

        $attente = Bien::where('user_id', auth()->id())
              ->where('statut','En attente de validation')
              ->count();

        // Total des likes pour tous les biens de l'utilisateur
        $totalLikes = Bien::where('user_id', auth()->id())->sum('likes');

        $likesParBien = Bien::where('user_id', $userId)
            ->where('statut', 'poster')
            ->select('id', 'type_bien', 'likes') // remplace 'type_bien' par la colonne réelle de nom
            ->get();

        // Préparer les labels et les valeurs pour le graphique
        $labels = $likesParBien->pluck('type_bien'); // ou 'id' si tu n'as pas le nom
        $values = $likesParBien->pluck('likes');
              
    // Return the dashboard view
    return view('dashboard_proprio/dashboard', compact(
        'values',
        'labels',
        'compter',
        'poster',
        'occuper',
        'tous',
        'attente',
        'biensOccuper',
        'biensAttente',
        'biensGroupes',
        'biensParMois',
        'totalLikes',    // <-- ajouté ici
        'likesParBien',
        'biensattente'
    ));

})->name('dashboard');





Route::get('/souscrire', function () {
     $biens = Bien::where('statut', 'Poster')-> get();
    return view('dashboard_clients/souscrire', compact('biens'));
})->name('souscrire');

Route::get('/mise_en_vente', function () {
    return view('dashboard_proprio/mettre_vente');
})->name('mise_en_vente');

Route::get('/mise_en_location', function () {
    return view('dashboard_proprio/mise_en_loc');
})->name('mise_en_loc');


Route::get('/profil', function () {
    return view('dashboard_proprio/profil');
})->name('profil');
Route::get('/test', function () {
    return "OK";
});

//Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/notifications', function()
{
         $notifs = Notification::where('user_id', auth()->id())
            ->orderBy('created_at','desc')
            ->get();

    // Récupère toutes les notifications de l'utilisateur connecté
    $notifs = Notification::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();

    // Calcule le temps écoulé pour chaque notification
    $notifs->each(function($notif) {

        $created = Carbon::parse($notif->created_at);
        $now     = Carbon::now();

        $minutes = $created->diffInMinutes($now);
        $hours   = $created->diffInHours($now);
        $days    = $created->diffInDays($now);

        if($minutes < 1){
            $notif->temps = "À l'instant";
        }
        elseif($minutes < 60){
            $notif->temps = (int)$minutes . " minutes";
        }
        elseif($hours < 24){
            $notif->temps = (int)$hours . " heures";
        }
        else{
            $notif->temps = (int)$days . " jours";
        }

    });

    return view('dashboard_proprio.notifications', compact('notifs'));

})->name('notifications');


Route::get('/historique', [Userscontrol::class, 'mesBiens'])->name('historique');

Route::get('Bien_en_attente', function() {
    // On récupère 10 biens par page (tu peux changer le nombre)
    $biens = Bien::where('user_id', auth()->id())
        ->where('statut', 'En attente de validation')
        ->paginate(3);

    return view('dashboard_proprio.bien_en_attente', compact('biens'));
})->name('bien_en_attente');

Route::get('/Bien_occuper', function () {
    $biens = Bien::where('user_id', auth()->id())
        ->where('statut', 'Occuper')
        ->paginate(3); // paginate récupère déjà les résultats

    return view('dashboard_proprio.bien_occuper', compact('biens'));
})->name('bien_occuper');

Route::get('/Bien_poster', function () {
    $biens = Bien::where('user_id', auth()->id())
        ->where('statut', 'Poster')
        ->paginate(3);
       

    return view('dashboard_proprio.bien_poster', compact('biens'));
})->name('bien_poster');


Route::get('/details/{bien}', function (Bien $bien) {
    return view('dashboard_proprio/details_bien', compact('bien'));
})->name('details');


/*Route::get('/details/{bien}', function ($id){
    $bien = Bien::find($id);
    $attributs = array_filter($bien->toArray(), function($value) {
        return $value !== null;
    });
    unset($attributs['id']);
    unset($attributs['created_at']);
    unset($attributs['updated_at']);

    return view('biens.show', compact('bien', 'attributs'));
})->name('detail');*/

Route::get('/details_biens/{vente}', function (Bien $vente) {
    return view('dashboard_gerant/details', compact('vente'));
})->name('details_biens');




Route::get('/dashboard_gerant', function () {

    $types_biens = ['terrain', 'maison', 'villa', 'appartement', 'immeuble'];

    $stats_types = [];

    foreach($types_biens as $type) {
        $stats_types[$type] = [
            'poster'  => Bien::where('type_bien', $type)->where('statut','Poster')->count(),
            'occuper' => Bien::where('type_bien', $type)->where('statut','occuper')->count(),
            'attente' => Bien::where('type_bien', $type)->where('statut','En attente de validation')->count(),
        ];
    }

    // Totaux généraux
    $poster = Bien::where('statut','Poster')->count();
    $occuper = Bien::where('statut','occuper')->count();
    $attente = Bien::where('statut','En attente de validation')->count();
    $tous = Bien::count();
    $proprietaires = User::count();

    return view('dashboard_gerant.dashboard', 
        compact('poster','occuper','attente','tous','proprietaires','stats_types','types_biens')
    );

})->name('dashboard_gerant');


Route::get('/liste_pro', function () {
    $pros = User::all();
    //->paginate(1);
       
    return view('dashboard_gerant/liste_pro', compact('pros'));
})->name('liste_pro');

Route::get('/poste_de_vente', function () {

    $ventes = Bien::with('user')
                ->where('type_operation', 'vente')
                ->where('statut', 'En attente de validation')
                ->get();

    return view('dashboard_gerant.poste_vente', compact('ventes'));

})->name('poste_de_vente');


Route::get('/poste_de_location', function () {

    $locations = Bien::with('user')
                ->where('type_operation', 'location')
                ->where('statut', 'En attente de validation')
                ->get();

    return view('dashboard_gerant.poste_location', compact('locations'));

})->name('poste_de_location');

Route::post('/validation/{id}', function ($id) {
    // Récupère le bien par ID
    $bien = Bien::findOrFail($id);

    // Change le statut
    $bien->statut = 'Poster';
    $bien->save();

    // Crée une notification pour l'utilisateur propriétaire
    Notification::create([
        'titre'   => 'Félicitations !',
        'message' => 'Votre bien ' . $bien->type_bien . ' a été validé avec succès.Il est actuellement poster sur IMMOSearch',
        'url'     => route('details_biens', $bien->id),
        'lu'      => 0,
        'bien_id' => $bien->id,
        'user_id' => $bien->user_id,
    ]);

    // Redirige vers la page précédente avec message succès
    return redirect()->back()->with('success', 'Bien validé avec succès et notification envoyée !');
})->name('validation_vente');


Route::post('/valider/{id}', function ($id) {
    // Récupère le bien par ID
    $bien = Bien::findOrFail($id);

    // Change le statut
    $bien->statut = 'Poster';
    $bien->save();

    // Crée une notification pour l'utilisateur propriétaire
    Notification::create([
        'titre'   => 'Félicitations !',
        'message' => 'Votre bien ' . $bien->type_bien . ' a été validé avec succès.Il est actuellement poster sur IMMOSearch',
        'url'     => route('details_biens', $bien->id),
        'lu'      => 0,
        'bien_id' => $bien->id,
        'user_id' => $bien->user_id,
    ]);

    // Redirige vers la page précédente avec message succès
    return redirect()->back()->with('success', 'Bien validé avec succès et notification envoyée !');
})->name('valider');


Route::post('/refuser/{bien}', function(Request $request, Bien $bien) {
    // 1️⃣ Validation du champ motif
    $request->validate([
        'motif' => 'required|string|max:1000',
    ]);

    // 2️⃣ Mise à jour du statut du bien
    $bien->statut = 'Refusé';
    $bien->save();

    // 3️⃣ Création d'une notification contenant le motif
    Notification::create([
        'titre' => 'Votre bien a été refusé',
        'message' => $request->motif,       // Ici le motif seulement
        'url' => route('details_biens', $bien->id), 
        'lu' => false,
        'bien_id' => $bien->id,
        'user_id' => $bien->user_id,        // Le propriétaire du bien
    ]);

    // 4️⃣ Redirection avec message
    return redirect()->back()->with('success', 'Le bien a été refusé et le propriétaire a été notifié.');
})->name('refuser');


Route::get('/les_biens_en_ventes', function () {

    $ventes = Bien::with('user')
                ->where('type_operation', 'vente')
                ->where('statut', 'Poster')
                ->get();

    return view('dashboard_gerant.les_ventes', compact('ventes'));

})->name('les_biens_en_ventes');



Route::get('/les_biens_vendus', function () {

    $ventes = Bien::with('user')
                ->where('type_operation', 'vente')
                ->where('statut', 'Occuper')
                ->get();

    return view('dashboard_gerant.vente_occuper', compact('ventes'));

})->name('les_biens_vendus');


Route::get('/les_biens_louer', function () {

    $locations = Bien::with('user')
                ->where('type_operation', 'location')
                ->where('statut', 'Occuper')
                ->get();

    return view('dashboard_gerant.location_occuper', compact('locations'));

})->name('les_biens_louer');



Route::get('/les_biens_en_locations', function () {

    $locations = Bien::with('user')
                ->where('type_operation', 'location')
                ->where('statut', 'Poster')
                ->get();

    return view('dashboard_gerant.les_locations', compact('locations'));

})->name('les_biens_en_location');


Route::get('/historique_gerant', function () {
    return view('dashboard_gerant.historique_gerant');
})->name('historique_gerant');


Route::get('menu_horizontal', function () {
    return view('dashboard_proprio/menu_horizontal');
})->name('menu_horizontal');

Route::post('/mise_en_vente', [App\Http\Controllers\Mise_en_vente_Controlleur::class, 'storeVente'])->name('mise_en_ve');
Route::post('/mise_en_location', [App\Http\Controllers\Mise_en_location_Controlleur::class, 'storeLocation'])->name('mise_en_lo');

Route::post('/poster', [App\Http\Controllers\Userscontrol::class, 'enregistrement'])->name('enregistrement');
Route::post('/login', [App\Http\Controllers\Userscontrol::class, 'connexion'])->name('connexion');


Route::get('/dashboard_clients', function () {
    return view('dashboard_clients.dashboard');
})->name('dashboard_clients');


//CLIENTS

Route::post('/propreties', [App\Http\Controllers\Userscontrol::class, 'enregistrement_client'])->name('enregistrement_client');
