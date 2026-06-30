<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Bien;

class Mise_en_vente_Controlleur extends Controller
{
    // Appel principal
    public function storeVente(Request $request)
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
        // Validation des champs pour terrain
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
            'acte_propriete' => 'required|file',
            'certificat_non_gage' => 'required|file',
            'plan_topographique' => 'required|file',
            'quitus_fiscal' => 'required|file',
            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
            'confirmation' => 'required',
        ]);

        // Upload fichiers
        $actePropriete = $request->file('acte_propriete')->store('biens/files', 'public');
        $certificatNonGage = $request->file('certificat_non_gage')->store('biens/files', 'public');
        $planTopographique = $request->file('plan_topographique')->store('biens/files', 'public');
        $quitusFiscal = $request->file('quitus_fiscal')->store('biens/files', 'public');
        $photoUn = $request->file('photo_un')->store('biens/photos', 'public');
        $photoDeux = $request->file('photo_deux')->store('biens/photos', 'public');
        $photoTrois = $request->file('photo_trois')->store('biens/photos', 'public');
        $photoQuatre = $request->file('photo_quatre')->store('biens/photos', 'public');
        $video = $request->file('video')->store('biens/videos', 'public');

        // Enregistrement en base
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
        $terrain->acte_propriete = $actePropriete;
        $terrain->certificat_non_gage = $certificatNonGage;
        $terrain->plan_topographique = $planTopographique;
        $terrain->quitus_fiscal = $quitusFiscal;
        $terrain->photo_un = $photoUn;
        $terrain->photo_deux = $photoDeux;
        $terrain->photo_trois = $photoTrois;
        $terrain->photo_quatre = $photoQuatre;
        $terrain->video = $video;
        
        $terrain->type_operation = 'vente';
        $terrain->user_id = Auth ::id();
        

        // Champs non obligatoires pour terrain
        $terrain->meuble = null;
        $terrain->nombre_salles_bain = null;
        $terrain->nombre_de_pieces = null;
        $terrain->superficie_habitable = null;
        $terrain->nombre_appartements = null;
        $terrain->loyer = null;
        $terrain->avance = null;
        $terrain->caution = null;

        $terrain->save();

        return redirect()->back()->with('success', 'Terrain enregistré avec succès');
    }



    // Enregistrement maison
   

    public function storeMaison(Request $request)
    {
        // Validation
        $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'meuble' => 'required|string',
            'titre_foncier' => 'required|string',
            'nombre_salles_bain' => 'required|integer',
            'adresse' => 'required|string',
            'nombre_pieces' => 'required|integer',
            'superficie_habitable' => 'required|numeric',
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
            'acte_propriete' => 'required|file',
            'certificat_non_gage' => 'required|file',
            'plan_topographique' => 'required|file',
            'quitus_fiscal' => 'required|file',
            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
        ]);

        // Upload fichiers et récupérer les chemins
        $actePropriete = $request->file('acte_propriete')->store('biens/files', 'public');
        $certificatNonGage = $request->file('certificat_non_gage')->store('biens/files', 'public');
        $planTopographique = $request->file('plan_topographique')->store('biens/files', 'public');
        $quitusFiscal = $request->file('quitus_fiscal')->store('biens/files', 'public');
        $photoUn = $request->file('photo_un')->store('biens/photos', 'public');
        $photoDeux = $request->file('photo_deux')->store('biens/photos', 'public');
        $photoTrois = $request->file('photo_trois')->store('biens/photos', 'public');
        $photoQuatre = $request->file('photo_quatre')->store('biens/photos', 'public');
        $video = $request->file('video')->store('biens/videos', 'public');

        // Enregistrement en base
        $maison = new Bien();
        $maison->type_bien = $validatedData['type_bien'];
        $maison->prix = $validatedData['prix'];
        $maison->titre_foncier = $validatedData['titre_foncier'];
        $maison->meuble = $validatedData['meuble'];
        $maison->adresse = $validatedData['adresse'];
        $maison->superficie_habitable = $validatedData['superficie_habitable'];
        $maison->nombre_salles_bain = $validatedData['nombre_salles_bain'];
        $maison->nombre_de_pieces = $validatedData['nombre_pieces'];
        $maison->description = $validatedData['description'];
        $maison->departement = $validatedData['departement'];
        $maison->commune = $validatedData['commune'];
        $maison->arrondissement = $validatedData['arrondissement'];
        $maison->acte_propriete = $actePropriete;
        $maison->certificat_non_gage = $certificatNonGage;
        $maison->plan_topographique = $planTopographique;
        $maison->quitus_fiscal = $quitusFiscal;
        $maison->photo_un = $photoUn;
        $maison->photo_deux = $photoDeux;
        $maison->photo_trois = $photoTrois;
        $maison->photo_quatre = $photoQuatre;
        $maison->video = $video;
        
        $maison->type_operation = 'vente';
        $maison->user_id = Auth::id();

        // Champs non pertinents pour maison
        $maison->superficie = null;
        $maison->nombre_appartements = null;

        $maison->save();

        return redirect()->back()->with('success', 'Maison enregistrée avec succès');
    }


    // Enregistrement villa
  

    public function storeVilla(Request $request)
    {
        // Validation
        $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'meuble' => 'required|string',
            'titre_foncier' => 'required|string',
            'nombre_salles_bain' => 'required|integer',
            'adresse' => 'required|string',
            'nombre_pieces' => 'required|integer',
            'superficie_habitable' => 'required|numeric',
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
            'acte_propriete' => 'required|file',
            'certificat_non_gage' => 'required|file',
            'plan_topographique' => 'required|file',
            'quitus_fiscal' => 'required|file',
            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
        ]);

        // Upload fichiers et stocker les chemins
        $actePropriete = $request->file('acte_propriete')->store('biens/files', 'public');
        $certificatNonGage = $request->file('certificat_non_gage')->store('biens/files', 'public');
        $planTopographique = $request->file('plan_topographique')->store('biens/files', 'public');
        $quitusFiscal = $request->file('quitus_fiscal')->store('biens/files', 'public');
        $photoUn = $request->file('photo_un')->store('biens/photos', 'public');
        $photoDeux = $request->file('photo_deux')->store('biens/photos', 'public');
        $photoTrois = $request->file('photo_trois')->store('biens/photos', 'public');
        $photoQuatre = $request->file('photo_quatre')->store('biens/photos', 'public');
        $video = $request->file('video')->store('biens/videos', 'public');

        // Création de la villa
        $villa = new Bien();
        $villa->type_bien = $validatedData['type_bien'];
        $villa->prix = $validatedData['prix'];
        $villa->titre_foncier = $validatedData['titre_foncier'];
        $villa->meuble = $validatedData['meuble'];
        $villa->adresse = $validatedData['adresse'];
        $villa->superficie_habitable = $validatedData['superficie_habitable'];
        $villa->nombre_salles_bain = $validatedData['nombre_salles_bain'];
        $villa->nombre_de_pieces = $validatedData['nombre_pieces'];
        $villa->description = $validatedData['description'];
        $villa->departement = $validatedData['departement'];
        $villa->commune = $validatedData['commune'];
        $villa->arrondissement = $validatedData['arrondissement'];
        $villa->acte_propriete = $actePropriete;
        $villa->certificat_non_gage = $certificatNonGage;
        $villa->plan_topographique = $planTopographique;
        $villa->quitus_fiscal = $quitusFiscal;
        $villa->photo_un = $photoUn;
        $villa->photo_deux = $photoDeux;
        $villa->photo_trois = $photoTrois;
        $villa->photo_quatre = $photoQuatre;
        $villa->video = $video;
        
        $villa->type_operation = 'vente';
        $villa->user_id = Auth::id();

        // Champs non pertinents pour villa
        $villa->superficie = null;
        $villa->nombre_appartements = null;

        $villa->save();

        return redirect()->back()->with('success', 'Villa enregistrée avec succès');
    }


    public function storeImmeuble(Request $request)
    {
        // Validation
        $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'titre_foncier' => 'required|string',
            'adresse' => 'required|string',
            'nombre_appartements' => 'required|numeric', // corrigé le nom
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
            'acte_propriete' => 'required|file',
            'certificat_non_gage' => 'required|file',
            'plan_topographique' => 'required|file',
            'quitus_fiscal' => 'required|file',
            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
        ]);

        // Upload fichiers et récupérer les chemins
        $actePropriete = $request->file('acte_propriete')->store('biens/files', 'public');
        $certificatNonGage = $request->file('certificat_non_gage')->store('biens/files', 'public');
        $planTopographique = $request->file('plan_topographique')->store('biens/files', 'public');
        $quitusFiscal = $request->file('quitus_fiscal')->store('biens/files', 'public');
        $photoUn = $request->file('photo_un')->store('biens/photos', 'public');
        $photoDeux = $request->file('photo_deux')->store('biens/photos', 'public');
        $photoTrois = $request->file('photo_trois')->store('biens/photos', 'public');
        $photoQuatre = $request->file('photo_quatre')->store('biens/photos', 'public');
        $video = $request->file('video')->store('biens/videos', 'public');

        // Enregistrement en base
        $immeuble = new Bien();
        $immeuble->type_bien = $validatedData['type_bien'];
        $immeuble->prix = $validatedData['prix'];
        $immeuble->titre_foncier = $validatedData['titre_foncier'];
        $immeuble->adresse = $validatedData['adresse'];
        $immeuble->description = $validatedData['description'];
        $immeuble->departement = $validatedData['departement'];
        $immeuble->commune = $validatedData['commune'];
        $immeuble->arrondissement = $validatedData['arrondissement'];
        $immeuble->acte_propriete = $actePropriete;
        $immeuble->certificat_non_gage = $certificatNonGage;
        $immeuble->plan_topographique = $planTopographique;
        $immeuble->quitus_fiscal = $quitusFiscal;
        $immeuble->photo_un = $photoUn;
        $immeuble->photo_deux = $photoDeux;
        $immeuble->photo_trois = $photoTrois;
        $immeuble->photo_quatre = $photoQuatre;
        $immeuble->video = $video;
        
        $immeuble->type_operation = 'vente';
        $immeuble->user_id = Auth::id();

        // Champs spécifiques aux immeubles
        $immeuble->nombre_appartements = $validatedData['nombre_appartements'];

        // Champs non pertinents pour immeuble
        $immeuble->meuble = null;
        $immeuble->nombre_salles_bain = null;
        $immeuble->nombre_de_pieces = null;
        $immeuble->superficie_habitable = null;
        $immeuble->superficie = null;

        $immeuble->save();

        return redirect()->back()->with('success', 'Immeuble enregistré avec succès');
    }



     public function storeAppartement(Request $request)
    {
        // Validation des champs pour appartement
        $validatedData = $request->validate([
            'type_bien' => 'required|string',
            'prix' => 'required|numeric',
            'meuble' => 'required|string',
            //'titre_foncier' => 'required|string',
            'adresse' => 'required|string',
            'nombre_pieces' => 'required|numeric',
            //'superficie_habitable' => 'required|numeric',
            'description' => 'required|string',
            'departement' => 'required|string',
            'commune' => 'required|string',
            'arrondissement' => 'required|string',
            'acte_propriete' => 'required|file',
            'certificat_non_gage' => 'required|file',
            'plan_topographique' => 'required|file',
            'quitus_fiscal' => 'required|file',
            'photo_un' => 'required|file',
            'photo_deux' => 'required|file',
            'photo_trois' => 'required|file',
            'photo_quatre' => 'required|file',
            'video' => 'required|file',
            'confirmation' => 'required',
        ]);

        // Upload fichiers
        $actePropriete = $request->file('acte_propriete')->store('biens/files', 'public');
        $certificatNonGage = $request->file('certificat_non_gage')->store('biens/files', 'public');
        $planTopographique = $request->file('plan_topographique')->store('biens/files', 'public');
        $quitusFiscal = $request->file('quitus_fiscal')->store('biens/files', 'public');
        $photoUn = $request->file('photo_un')->store('biens/photos', 'public');
        $photoDeux = $request->file('photo_deux')->store('biens/photos', 'public');
        $photoTrois = $request->file('photo_trois')->store('biens/photos', 'public');
        $photoQuatre = $request->file('photo_quatre')->store('biens/photos', 'public');
        $video = $request->file('video')->store('biens/videos', 'public');

        // Enregistrement en base
        $appartement = new Bien();
        $appartement->type_bien = $validatedData['type_bien'];
        $appartement->prix = $validatedData['prix'];
        $appartement->nombre_de_pieces = $validatedData['nombre_pieces'];
        $appartement->meuble = $validatedData['meuble'];
        $appartement->adresse = $validatedData['adresse'];
       // $appartement->superficie_habitable = $validatedData['superficie_habitable'];
        //$appartement->salle_de_bain = $validatedData['salle_de_bain'];
        $appartement->description = $validatedData['description'];
        $appartement->departement = $validatedData['departement'];
        $appartement->commune = $validatedData['commune'];
        $appartement->arrondissement = $validatedData['arrondissement'];
        $appartement->acte_propriete = $actePropriete;
        
        $appartement->photo_un = $photoUn;
        $appartement->photo_deux = $photoDeux;
        $appartement->photo_trois = $photoTrois;
        $appartement->photo_quatre = $photoQuatre;
        $appartement->video = $video;
       
        $appartement->type_operation = 'vente';
        $appartement->user_id = Auth ::id();
        

        // Champs non obligatoires pour maison
        //$maison->meuble = null;
        //$maison->nombre_salles_bain = null;
        //$maison->nombre_de_pieces = null;
        $appartement->superficie = null;
        //$appartement->nombre_appartements = null;

        $appartement->save();

        return redirect()->back()->with('success', 'appartement enregistré avec succès');
    }
}