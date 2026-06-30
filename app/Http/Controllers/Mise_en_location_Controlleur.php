<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Bien;
use App\Models\Notification;





class Mise_en_location_Controlleur extends Controller
{
    // Appel principal
    public function storeLocation(Request $request)
    {
        return $this->condiction($request);
    }

    // Gestion selon le type de bien
    public function condiction(Request $request)
    {
        $type = $request->input('type_bien');

        switch ($type) {
            case 'terrain':
                return $this->storeParcelle($request);

            case 'maison':
                return $this->storeMaison($request);
            case 'villa':
                 return $this->storeVilla($request);
            case 'immeuble':
                 return $this->storeImmeuble($request);
            case 'appartement':
                return $this->storeAppartement($request);

            default:
                return redirect()->back()->with('error', 'Type de bien non valide');
        }
    }

    // Enregistrement terrain

    public function storeParcelle(Request $request)
    {
        // Validation des champs
        $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'titre_foncier' => 'required|string',
            'adresse' => 'required|string',
            'superficie' => 'required|numeric',
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
            'loyer' => 'required|numeric',
            'caution' => 'required|numeric',
            'avance' => 'required|string',

            'acte_propriete' => 'required|file',

            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
            'confirmation' => 'required',
        ]);

        // Création du bien
        $terrain = new Bien();
        $terrain->type_bien = $validatedData['type_bien'];
        $terrain->prix = $validatedData['prix'];
        $terrain->titre_foncier = $validatedData['titre_foncier'];
        $terrain->adresse = $validatedData['adresse'];
        $terrain->superficie = $validatedData['superficie'];
        $terrain->description = $validatedData['description'];
        $terrain->departement = $validatedData['departement'];
        $terrain->commune = $validatedData['commune'];
        $terrain->arrondissement = $validatedData['arrondissement'];
        $terrain->loyer = $validatedData['loyer'];
        $terrain->caution = $validatedData['caution'];
        $terrain->avance = $validatedData['avance'];

        // Stockage fichiers
        $terrain->acte_propriete = $request->file('acte_propriete')->store('biens/files', 'public');

        $terrain->photo_un = $request->file('photo_un')->store('biens/files', 'public');
        $terrain->photo_deux = $request->file('photo_deux')->store('biens/files', 'public');
        $terrain->photo_trois = $request->file('photo_trois')->store('biens/files', 'public');
        $terrain->photo_quatre = $request->file('photo_quatre')->store('biens/files', 'public');
        $terrain->video = $request->file('video')->store('biens/files', 'public');

        $terrain->type_operation = 'location';

        // Vérification que l'utilisateur est connecté
        $terrain->user_id = Auth::id(); // 1 = ID par défaut si aucun user connecté

        // Champs non obligatoires


        $terrain->save();


        $notif = new notification();
        $notif->titre = "Nouveau Poste";
        $notif->message = "Votre  $terrain->type_bien est enregistrer et attent la validation de l'agence pour ca visibilité. Merci de partienter";
        $notif->titre = 'Nouveau Poste';
        $notif->url = route('details', $terrain->id);
        $notif->bien_id = $terrain->id;
        $notif->user_id =  Auth::id();
        $notif->save();
        return redirect()->back()->with('success', 'Terrain enregistré avec succès');
    }


    // Enregistrement maison
     public function storeMaison(Request $request)
    {
         $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'titre_foncier' => 'required|string',
            'adresse' => 'required|string',
            'meuble' => 'required|string',
            'nombre_salles_bain' => 'required|numeric',
            'nombre_pieces' => 'required|integer',

            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
            'loyer' => 'required|numeric',
            'caution' => 'required|numeric',
            'avance' => 'required|string',

            'acte_propriete' => 'required|file',

            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
            'confirmation' => 'required',
        ]);

        $maison = new Bien();
        $maison->type_bien = $validatedData['type_bien'];
        $maison->prix = $validatedData['prix'];
        $maison->titre_foncier = $validatedData['titre_foncier'];
        $maison->adresse = $validatedData['adresse'];
        $maison->meuble = $validatedData['meuble'];
        $maison->nombre_de_pieces = $validatedData['nombre_pieces'];
        $maison->nombre_salles_bain = $validatedData['nombre_salles_bain'];
        $maison->description = $validatedData['description'];
        $maison->departement = $validatedData['departement'];
        $maison->commune = $validatedData['commune'];
        $maison->arrondissement = $validatedData['arrondissement'];
        $maison->loyer = $validatedData['loyer'];
        $maison->caution = $validatedData['caution'];
        $maison->avance = $validatedData['avance'];

        // Stockage fichiers
         $maison->acte_propriete = $request->file('acte_propriete')->store('biens/files', 'public');

        $maison->photo_un = $request->file('photo_un')->store('biens/files', 'public');
        $maison->photo_deux = $request->file('photo_deux')->store('biens/files', 'public');
        $maison->photo_trois = $request->file('photo_trois')->store('biens/files', 'public');
        $maison->photo_quatre = $request->file('photo_quatre')->store('biens/files', 'public');
        $maison->video = $request->file('video')->store('biens/files', 'public');

        $maison->type_operation = 'location';

        // Vérification que l'utilisateur est connecté
        $maison->user_id = Auth::id(); // 1 = ID par défaut si aucun user connecté

        // Champs non obligatoires


        $maison->save();

        return redirect()->back()->with('success', 'Maison enregistré avec succès');
    }


    // Enregistrement villa
    public function storeVilla(Request $request)
    {
        // Validation des champs pour villa
        $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'meuble' => 'required|string',
            'titre_foncier' => 'required|string',
            'nombre_salles_bain' => 'required|numeric',
            'adresse' => 'required|string',

            'nombre_pieces' => 'required|integer',
            //'superficie_habitable' => 'required|numeric',
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
             'loyer' => 'required|numeric',
            'caution' => 'required|numeric',
            'avance' => 'required|string',
            'acte_propriete' => 'required|file',

            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
            'confirmation' => 'required',
        ]);

        // Upload fichiers
        $actePropriete = $request->file('acte_propriete');

        $photoUn = $request->file('photo_un');
        $photoDeux = $request->file('photo_deux');
        $photoTrois = $request->file('photo_trois');
        $photoQuatre = $request->file('photo_quatre');
        $video = $request->file('video');

        // Enregistrement en base
        $villa = new Bien();
        $villa->type_bien = $validatedData['type_bien'];
        $villa->prix = $validatedData['prix'];
        $villa->titre_foncier = $validatedData['titre_foncier'];
        $villa->meuble = $validatedData['meuble'];
        $villa->adresse = $validatedData['adresse'];
        $villa->nombre_de_pieces = $validatedData['nombre_pieces'];
        $villa->nombre_salles_bain = $validatedData['nombre_salles_bain'];

        $villa->description = $validatedData['description'];
        $villa->departement = $validatedData['departement'];
        $villa->commune = $validatedData['commune'];
        $villa->arrondissement = $validatedData['arrondissement'];

        $villa->loyer = $validatedData['loyer'];
        $villa->caution = $validatedData['caution'];
        $villa->avance = $validatedData['avance'];

        $villa->acte_propriete = $request->file('acte_propriete')->store('biens/files', 'public');

        $villa->photo_un = $request->file('photo_un')->store('biens/files', 'public');
        $villa->photo_deux = $request->file('photo_deux')->store('biens/files', 'public');
        $villa->photo_trois = $request->file('photo_trois')->store('biens/files', 'public');
        $villa->photo_quatre = $request->file('photo_quatre')->store('biens/files', 'public');
        $villa->video = $request->file('video')->store('biens/files', 'public');
        $villa->type_operation = 'location';
        $villa->user_id = Auth ::id();


        // Champs non obligatoires pour maison
        //$maison->meuble = null;
        //$maison->nombre_salles_bain = null;
        //$maison->nombre_pieces = null;
        $villa->superficie = null;
        $villa->nombre_appartements = null;

        $villa->save();

        return redirect()->back()->with('success', 'Villa enregistré avec succès');
    }


     public function storeImmeuble(Request $request)
    {
        // Validation des champs pour immeuble
        $validatedData = $request->validate([

            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'nombre_salles_bain' => 'required|numeric',
            'meuble' => 'required|string',
            'titre_foncier' => 'required|string',
            'adresse' => 'required|string',
            'nombre_appartements' => 'required|numeric',

            //'superficie_habitable' => 'required|numeric',
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
             'loyer' => 'required|numeric',
            'caution' => 'required|numeric',
            'avance' => 'required|string',
            'acte_propriete' => 'required|file',

            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
            'confirmation' => 'required',
        ]);

        // Upload fichiers
        $actePropriete = $request->file('acte_propriete');

        $photoUn = $request->file('photo_un');
        $photoDeux = $request->file('photo_deux');
        $photoTrois = $request->file('photo_trois');
        $photoQuatre = $request->file('photo_quatre');
        $video = $request->file('video');

        // Enregistrement en base
        $immeuble = new Bien();
        $immeuble->type_bien = $validatedData['type_bien'];
        $immeuble->prix = $validatedData['prix'];
        $immeuble->titre_foncier = $validatedData['titre_foncier'];
        $immeuble->meuble = $validatedData['meuble'];
        $immeuble->adresse = $validatedData['adresse'];
        $immeuble->nombre_salles_bain = $validatedData['nombre_salles_bain'];
        $immeuble->nombre_appartements = $validatedData['nombre_appartements'];

        $immeuble->description = $validatedData['description'];
        $immeuble->departement = $validatedData['departement'];
        $immeuble->commune = $validatedData['commune'];
        $immeuble->arrondissement = $validatedData['arrondissement'];

        $immeuble->loyer = $validatedData['loyer'];
        $immeuble->caution = $validatedData['caution'];
        $immeuble->avance = $validatedData['avance'];

        $immeuble->acte_propriete = $request->file('acte_propriete')->store('biens/files', 'public');

        $immeuble->photo_un = $request->file('photo_un')->store('biens/files', 'public');
        $immeuble->photo_deux = $request->file('photo_deux')->store('biens/files', 'public');
        $immeuble->photo_trois = $request->file('photo_trois')->store('biens/files', 'public');
        $immeuble->photo_quatre = $request->file('photo_quatre')->store('biens/files', 'public');
        $immeuble->video = $request->file('video')->store('biens/files', 'public');
        $immeuble->type_operation = 'location';
        $immeuble->user_id = Auth ::id();


        // Champs non obligatoires pour maison
        //$maison->meuble = null;
        //$maison->nombre_salles_bain = null;
        //$maison->nombre_pieces = null;
        $immeuble->superficie = null;
        //$immeuble->nombre_appartements = null;

        $immeuble->save();

        return redirect()->back()->with('success', 'immeuble enregistré avec succès');
    }



     public function storeAppartement(Request $request)
    {
        // Validation des champs pour appartement
        $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'meuble' => 'required|string',
            'titre_foncier' => 'required|string',
            'adresse' => 'required|string',
            'nombre_pieces' => 'required|numeric',
            'nombre_salles_bain' => 'required|numeric',

            //'superficie_habitable' => 'required|numeric',
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
             'loyer' => 'required|numeric',
            'caution' => 'required|numeric',
            'avance' => 'required|string',
            'acte_propriete' => 'required|file',

            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
            'confirmation' => 'required',
        ]);

        // Upload fichiers
        $actePropriete = $request->file('acte_propriete');

        $photoUn = $request->file('photo_un');
        $photoDeux = $request->file('photo_deux');
        $photoTrois = $request->file('photo_trois');
        $photoQuatre = $request->file('photo_quatre');
        $video = $request->file('video');

        // Enregistrement en base
        $appartement = new Bien();
        $appartement->type_bien = $validatedData['type_bien'];
        $appartement->prix = $validatedData['prix'];
        $appartement->nombre_de_pieces = $validatedData['nombre_pieces'];
        $appartement->meuble = $validatedData['meuble'];
        $appartement->adresse = $validatedData['adresse'];
        $appartement->titre_foncier = $validatedData['titre_foncier'];
       // $appartement->superficie_habitable = $validatedData['superficie_habitable'];
        $appartement->nombre_salles_bain = $validatedData['nombre_salles_bain'];
        $appartement->description = $validatedData['description'];
        $appartement->departement = $validatedData['departement'];
        $appartement->commune = $validatedData['commune'];
        $appartement->arrondissement = $validatedData['arrondissement'];

        $appartement->loyer = $validatedData['loyer'];
        $appartement->caution = $validatedData['caution'];
        $appartement->avance = $validatedData['avance'];

        $appartement->acte_propriete = $request->file('acte_propriete')->store('biens/files', 'public');

        $appartement->photo_un = $request->file('photo_un')->store('biens/files', 'public');
        $appartement->photo_deux = $request->file('photo_deux')->store('biens/files', 'public');
        $appartement->photo_trois = $request->file('photo_trois')->store('biens/files', 'public');
        $appartement->photo_quatre = $request->file('photo_quatre')->store('biens/files', 'public');
        $appartement->video = $request->file('video')->store('biens/files', 'public');
        $appartement->type_operation = 'location';
        $appartement->user_id = Auth ::id();


        // Champs non obligatoires pour maison
        //$maison->meuble = null;
        //$maison->nombre_salles_bain = null;
        //$maison->nombre_pieces = null;
        $appartement->superficie = null;
        //$appartement->nombre_appartements = null;

        $appartement->save();

        return redirect()->back()->with('success', 'appartement enregistré avec succès');
    }
}
