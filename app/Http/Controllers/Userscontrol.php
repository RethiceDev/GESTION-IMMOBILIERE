<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;         // <-- import Mail
use App\Mail\WelcomeMail;
use App\Models\Bien;


class Userscontrol extends Controller
{
    public function enregistrement(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'telephone' => 'required|',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    $user = new User();
    $user->nom = $request->nom;
    $user->prenom = $request->prenom;
     $user->telephone = $request->telephone;
    $user->email = $request->email;
    $user->password = bcrypt($request->password);
    $user->statut = 1;


    // envoyer avant sauvegarde
    Mail::to($user->email)->send(new WelcomeMail($user));

    $user->save();

    return redirect()->route('login')
        ->with('success', 'Propriétaire enregistré avec succès, connectez-vous !');
}


public function connexion(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:Users,email',
        'password' => 'required',
    ]);
    $credentials = $request->only('email','password');
    if(auth()->attempt($credentials))
    {   $user = auth()->User();
        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'Email ou mot de passe incorrect.',
    ]);
}

 public function ajouter(Request $request)
{
        // Validation
       $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'telephone' => 'required|',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    $user = new User();
    $user->nom = $request->nom;
    $user->prenom = $request->prenom;
     $user->telephone = $request->telephone;
    $user->email = $request->email;
    $user->password = bcrypt($request->password);
    $user->statut = proprietaire;


    // envoyer avant sauvegarde
    Mail::to($user->email)->send(new WelcomeMail($user));

    $user->save();

        return redirect()->route('login')->with('success', 'Propriétaire enregistré avec succès connecter vous !');
}


//selection des biens

public function mesBiens()
{
    $biens = Bien::where('user_id', auth()->id())
                 ->orderBy('created_at', 'desc')
                 ->paginate(4);

    return view('dashboard_proprio.historique', compact('biens'));
}


public function plus($id)
{
$bien = Bien::findOrFail($id);


return view('biens.plus', compact('bien'));

}

public function enregistrement_client(Request $request)
{
    $request ->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|integer|',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string',

    ]);

    $user = new User();
    $user->nom = $request->nom;
    $user->prenom = $request->prenom;
    $user->telephone = $request->telephone;
    $user->email = $request->email;
    $user->password = bcrypt($request->password);
    $user->statut = client;

    // envoyer avant sauvegarde
    Mail::to($user->email)->send(new WelcomeMail($user));

    $user->save();

    return redirect()->route('dashboard_clients')
        ->with('success', 'Vous etes enregistré avec succès !');

}

}
