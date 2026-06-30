<!DOCTYPE html>
<html lang="zxx">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
         @include('head');

<body>
     
    <!--! ================================================================ !-->
    <!--! [Start] Navigation Manu !-->
    <!--! ================================================================ !-->
    <nav class="nxl-navigation">
        @include('header');
        @include('menu_horizontal');
    </nav>

     <style>
            /* ===== Style pour les messages d'erreur sous les champs ===== */
            #alert {
                border: 1px  #dc3545 !important; /* contour rouge */
                background-color: #ffe5e5;             /* fond rose clair */
                border-radius: 0.25rem;
                padding: 0.25rem;
            }

            /* ===== Style pour le message de succès après enregistrement ===== */
            #suc {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.75rem 1rem;
                border-left: 5px solid #FFC107; /* accent jaune */
                background-color: #01bb00;       /* vert clair doux */
                color: #155724;                  /* vert foncé texte */
                border-radius: 0.25rem;
                box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                font-weight: 500;
            }
    </style>  
    
     <main class="nxl-container">

                
                  

               

               <!-- Assure-toi d’avoir Font Awesome inclus dans ton projet -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->

              <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-lg-10">

                        <!-- Formulaire transparent avec ombre légère -->
                        <div class="card shadow-lg p-4 rounded-4" 
                            style="background-color: rgba(255, 255, 255, 0.05); backdrop-filter: blur(12px); border: none;">

                        
       <form novalidate method="POST" action="{{ route('mise_en_lo') }}" enctype="multipart/form-data">
            @csrf
        <!-- ================= INFORMATIONS SUR LE BIEN ================= -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                

                @if(session('success'))
                    <div id="suc" class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-3 mt-2">

                <!-- TYPE BIEN -->
<div class="col-md-6">
    <label for="typeBien" class="form-label fw-semibold text-warning">Type de bien</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-home"></i></span>
        <select class="form-select border-warning text-dark" name="type_bien" id="typeBien" required>
            <option disabled selected value="">Choisir...</option>
            <option value="terrain">Terrain</option>
            <option value="maison">Maison</option>
            <option value="villa">Villa</option>
            <option value="appartement">Appartement</option>
            <option value="immeuble">Immeuble</option>
        </select>
    </div>
    @error('type_bien')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

                <!-- PRIX -->
<div class="col-md-6 mb-3">
    <label for="prix" class="form-label fw-semibold text-warning">Prix souhaité (FCFA)</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-money-bill-wave"></i></span>
        <input type="number" class="form-control border-warning text-dark" name="prix" id="prix" placeholder="Entrez le prix" required>
    </div>
    @error('prix')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

                <!-- MEUBLÉ -->
<div class="col-md-6 mb-3" id="blocMeuble">
    <label for="meubleSelect" class="form-label fw-semibold text-warning">Meublé</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-couch"></i></span>
        <select class="form-select border-warning text-dark" name="meuble" id="meubleSelect" required>
            <option disabled selected value="">Sélectionnez...</option>
            <option value="oui">Oui</option>
            <option value="non">Non</option>
        </select>
    </div>
    @error('meuble')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

               <!-- TITRE FONCIER -->
<div class="col-md-6 mb-3">
    <label for="titreFoncier" class="form-label fw-semibold text-warning">Titre Foncier</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-file-signature"></i></span>
        <select class="form-select border-warning text-dark" name="titre_foncier" id="titreFoncier" required>
            <option disabled selected value="">Sélectionnez...</option>
            <option value="oui">Oui</option>
            <option value="non">Non</option>
        </select>
    </div>
    @error('titre_foncier')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

<!-- SALLE DE BAIN -->
<div class="col-md-6 mb-3" id="blocSalleBain">
    <label for="salleInput" class="form-label fw-semibold text-warning">Salle de bain</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-bath"></i></span>
        <input type="number" class="form-control border-warning text-dark" name="nombre_salles_bain" id="salleInput">
    </div>
    @error('nombre_salles_bain')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

<!-- ADRESSE -->
<div class="col-md-6 mb-3">
    <label for="adresse" class="form-label fw-semibold text-warning">Adresse du bien</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-location-dot"></i></span>
        <input type="text" class="form-control border-warning text-dark" name="adresse" id="adresse" required>
    </div>
    @error('adresse')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>
                <!-- ===== SECTION TERRAIN ===== -->
<div id="sectionTerrain" class="d-none">
    <div class="row mt-3">
        <div class="col-md-6 mb-3">
            <label for="superficie" class="form-label fw-semibold text-warning">Superficie (m²)</label>
            <div class="input-group">
                <span class="input-group-text bg-warning text-dark"><i class="fas fa-ruler-combined"></i></span>
                <input type="number" class="form-control border-warning text-dark @error('superficie') is-invalid @enderror" name="superficie" id="superficie" value="{{ old('superficie') }}">
            </div>
            @error('superficie')
                <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<!-- ===== SECTION HABITATION ===== -->
<div id="sectionHabitation" class="d-none">
    <div class="row mt-3">
        <div class="col-md-4 mb-3">
            <label for="nombre_pieces" class="form-label fw-semibold text-warning">Nombre de pièces</label>
            <div class="input-group">
                <span class="input-group-text bg-warning text-dark"><i class="fas fa-door-open"></i></span>
                <input type="number" class="form-control border-warning text-dark @error('nombre_pieces') is-invalid @enderror" name="nombre_pieces" id="nombre_pieces" value="{{ old('nombre_pieces') }}">
            </div>
            @error('nombre_pieces')
                <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
               <!--  <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold text-warning">Surface habitable (m²)</label>
                <input type="number" class="form-control border-warning text-dark" name="surface_habitable">
                </div>  -->
                <!-- ===== SECTION IMMEUBLE ===== -->
<div id="sectionImmeuble" class="d-none">
    <div class="row mt-3">
        <div class="col-md-6 mb-3">
            <label for="nombre_appartements" class="form-label fw-semibold text-warning">Nombre d'appartements</label>
            <div class="input-group">
                <span class="input-group-text bg-warning text-dark"><i class="fas fa-building"></i></span>
                <input type="number" class="form-control border-warning text-dark @error('nombre_appartements') is-invalid @enderror" name="nombre_appartements" id="nombre_appartements" value="{{ old('nombre_appartements') }}">
            </div>
            @error('nombre_appartements')
                <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<!-- DESCRIPTION -->
<div class="mb-3 mt-3">
    <label for="description" class="form-label fw-semibold text-warning">Description détaillée</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-align-left"></i></span>
        <textarea class="form-control border-warning text-dark @error('description') is-invalid @enderror" rows="4" name="description" id="description">{{ old('description') }}</textarea>
    </div>
    @error('description')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

<!-- ===== LOCALISATION ===== -->
<div class="d-flex align-items-center gap-2 mt-4">
    <i class="fas fa-map-marker-alt text-warning" style="opacity:0.7;"></i>
    <h5 class="mb-0 text-warning fw-bold">Localisation</h5>
</div>
<hr class="border-warning border-2 w-25">

<div class="row mt-3">
    <!-- Département -->
    <div class="col-md-4 mb-3">
        <label for="departement" class="form-label fw-semibold text-warning">Département</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-city"></i></span>
            <select class="form-select border-warning text-dark @error('departement') is-invalid @enderror" id="departement" name="departement" required>
                <option disabled selected value="">Choisir...</option>
            </select>
        </div>
        @error('departement')
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>

    <!-- Commune -->
    <div class="col-md-4 mb-3">
        <label for="commune" class="form-label fw-semibold text-warning">Commune</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-map"></i></span>
            <select class="form-select border-warning text-dark @error('commune') is-invalid @enderror" id="commune" name="commune" required>
                <option disabled selected value="">Choisir...</option>
            </select>
        </div>
        @error('commune')
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>

    <!-- Arrondissement -->
    <div class="col-md-4 mb-3">
        <label for="arrondissement" class="form-label fw-semibold text-warning">Arrondissement</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-map-pin"></i></span>
            <select class="form-select border-warning text-dark @error('arrondissement') is-invalid @enderror" id="arrondissement" name="arrondissement" required>
                <option disabled selected value="">Choisir...</option>
            </select>
        </div>
        @error('arrondissement')
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- ===== INFORMATION SUR LA LOCATION ===== -->
<div class="d-flex align-items-center gap-2 mt-4">
    <i class="fas fa-file-alt text-warning" style="opacity:0.7;"></i>
    <h5 class="mb-0 text-warning fw-bold">Information sur la location</h5>
</div>
<hr class="border-warning border-2 w-25">

<div class="row mt-3">
    <div class="col-md-6 mb-3">
        <label for="loyer" class="form-label fw-semibold text-warning">Loyer</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-coins"></i></span>
            <input type="number" class="form-control border-warning text-dark @error('loyer') is-invalid @enderror" name="loyer" id="loyer" value="{{ old('loyer') }}">
        </div>
        @error('loyer')
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="caution" class="form-label fw-semibold text-warning">Caution</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-shield-alt"></i></span>
            <input type="number" class="form-control border-warning text-dark @error('caution') is-invalid @enderror" name="caution" id="caution" value="{{ old('caution') }}">
        </div>
        @error('caution')
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="avance" class="form-label fw-semibold text-warning">Avance</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-calendar"></i></span>
            <select class="form-select border-warning text-dark @error('avance') is-invalid @enderror" name="avance" id="avance" required>
                <option disabled selected value=""> </option>
                <option value="1 Mois">1 Mois</option>
                <option value="2 Mois">2 Mois</option>
                <option value="3 Mois">3 Mois</option>
            </select>
        </div>
        @error('avance')
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>
</div>

                                <!-- ===== DOCUMENTS ===== -->
<div class="d-flex align-items-center gap-2 mt-4">
    <i class="fas fa-file-alt text-warning" style="opacity:0.7;"></i>
    <h5 class="mb-0 text-warning fw-bold">Documents</h5>
</div>
<hr class="border-warning border-2 w-25">

<div class="row mt-3">
    <div class="col-md-6 mb-3">
        <label for="acte_propriete" class="form-label fw-semibold text-warning">Acte de propriété (PDF)</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-file-pdf"></i></span>
            <input type="file" class="form-control border-warning text-dark @error('acte_propriete') is-invalid @enderror" name="acte_propriete" id="acte_propriete">
        </div>
        @error('acte_propriete')
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- ===== PHOTOS ===== -->
<div class="d-flex align-items-center gap-2 mt-4">
    <i class="fas fa-image text-warning" style="opacity:0.7;"></i>
    <h5 class="mb-0 text-warning fw-bold">Photos</h5>
</div>
<hr class="border-warning border-2 w-25">

<div class="row mt-3">
    @foreach(['photo_un','photo_deux','photo_trois','photo_quatre'] as $photo)
    <div class="col-md-6 mb-3">
        <label for="{{ $photo }}" class="form-label fw-semibold text-warning">{{ ucfirst(str_replace('_',' ',$photo)) }}</label>
        <div class="input-group">
            <span class="input-group-text bg-warning text-dark"><i class="fas fa-image"></i></span>
            <input type="file" multiple class="form-control border-warning text-dark @error($photo) is-invalid @enderror" name="{{ $photo }}" id="{{ $photo }}">
        </div>
        @error($photo)
            <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
        @enderror
    </div>
    @endforeach
</div>

                   <!-- ===== VIDEO ===== -->
<div class="col-md-6 mb-3">
    <label for="video" class="form-label fw-semibold text-warning">Vidéo de visite</label>
    <div class="input-group">
        <span class="input-group-text bg-warning text-dark"><i class="fas fa-video"></i></span>
        <input type="file" multiple class="form-control border-warning text-dark @error('video') is-invalid @enderror" name="video" id="video">
    </div>
    @error('video')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

<!-- ===== CONDITIONS ===== -->
<div class="form-check mt-3">
    <input class="form-check-input border-warning @error('confirmation') is-invalid @enderror" type="checkbox" name="confirmation" required id="confirmation">
    <label class="form-check-label fw-semibold text-warning" for="confirmation">
        Je confirme être le propriétaire légal du bien.
    </label>
    @error('confirmation')
        <div id="alert" class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>

<!-- ===== BOUTON DE SOUMISSION ===== -->
<div class="text-center mt-4">
    <button type="submit" class="btn btn-warning btn-lg px-5 fw-bold shadow">
        <i class="fas fa-rocket"></i> Mettre en location
    </button>
</div>

       </form>
                        </div>
                    </div>
                </div>
            </div>

<!-- JS pour activer les sections dynamiques -->


<script>

    document.addEventListener("DOMContentLoaded", function () {

        const typeBien = document.getElementById("typeBien");
        const sectionHabitation = document.getElementById("sectionHabitation");
        const sectionImmeuble = document.getElementById("sectionImmeuble");
        const sectionTerrain = document.getElementById("sectionTerrain");

        const blocMeuble = document.getElementById("blocMeuble");
        const blocSalleBain = document.getElementById("blocSalleBain");

        const meubleSelect = document.getElementById("meubleSelect");
        const salleInput = document.getElementById("salleInput");

        typeBien.addEventListener("change", function () {

        sectionHabitation.classList.add("d-none");
        sectionImmeuble.classList.add("d-none");
        sectionTerrain.classList.add("d-none");

        blocMeuble.classList.remove("d-none");
        blocSalleBain.classList.remove("d-none");

        meubleSelect.required = true;
        salleInput.required = true;

        if (this.value === "terrain") {

        sectionTerrain.classList.remove("d-none");

        blocMeuble.classList.add("d-none");
        blocSalleBain.classList.add("d-none");

        meubleSelect.required = false;
        salleInput.required = false;

        meubleSelect.value = "";
        salleInput.value = "";
        }

        if (["maison","villa","appartement"].includes(this.value)) {
        sectionHabitation.classList.remove("d-none");
        }

        if (this.value === "immeuble") {
        sectionImmeuble.classList.remove("d-none");
        }

        });

        });



    // Dynamique des sections selon type de bien
    const typeBien = document.getElementById("typeBien");
    const sectionHabitation = document.getElementById("sectionHabitation");
    const sectionImmeuble = document.getElementById("sectionImmeuble");
    const sectionTerrain = document.getElementById("sectionTerrain");

    typeBien.addEventListener("change", function () {
        sectionHabitation.classList.add("d-none");
        sectionImmeuble.classList.add("d-none");
        sectionTerrain.classList.add("d-none");

        if (this.value === "terrain") sectionTerrain.classList.remove("d-none");
        if (["maison","villa","appartement"].includes(this.value)) sectionHabitation.classList.remove("d-none");
        if (this.value === "immeuble") sectionImmeuble.classList.remove("d-none");
    });

    // Localisation dynamique (exemple simplifié)
   
</script>


<script>
        document.addEventListener("DOMContentLoaded", function () {

        const dataBenin = {

        "Alibori": {
            "Banikoara": ["Banikoara","Founougo","Gomparou","Goumori","Kokey","Ounet"],
            "Gogounou": ["Gogounou","Bagou","Gounarou","Sori"],
            "Kandi": ["Kandi","Angaradébou","Bensékou","Donwari","Saah","Sam","Sonsoro"],
            "Karimama": ["Karimama","Bogo-Bogo","Kompa","Monsey"],
            "Malanville": ["Malanville","Garou","Guéné","Madécali","Tomboutou","Toumboutou"]
        },

        "Atacora": {
            "Boukoumbé": ["Boukoumbé","Dipoli","Korontière","Kossoucoingou","Manta","Natta"],
            "Cobly": ["Cobly","Datori","Kountori","Tapoga"],
            "Kérou": ["Kérou","Brignamaro","Firou","Kaobagou"],
            "Kouandé": ["Kouandé","Birni","Chabi-Couma","Fô-Tancé"],
            "Matéri": ["Matéri","Dassari","Gouandé","Tantéga","Tchanhoun-Cossi"],
            "Natitingou": ["Natitingou","Kotopounga","Kouaba","Péporiyakou","Perma","Tchoumi-Tchoumi"],
            "Tanguiéta": ["Tanguiéta","Cotiakou","N'Dahonta","Taiacou","Tanongou"]
        },

        "Atlantique": {
            "Abomey-Calavi": ["Abomey-Calavi","Akassato","Godomey","Hêvié","Kpanroun","Ouedo","Togba","Zinvié"],
            "Allada": ["Allada","Agbanou","Ahouannonzoun","Attogon","Avakpa","Hinvi","Lissègazoun","Lon-Agonmey","Sékou","Togoudo"],
            "Kpomassè": ["Kpomassè","Agbanto","Agonkanmey","Dékanmey","Sègbèya"],
            "Ouidah": ["Ouidah","Avlékété","Djègbadji","Gakpé","Houakpé-Daho","Pahou","Savi"],
            "Sô-Ava": ["Sô-Ava","Ahomey-Lokpo","Dékanmey","Ganvié 1","Ganvié 2","Vekky"],
            "Toffo": ["Toffo","Ague","Colli-Agbamè","Coussi","Dame","Houègbo","Kpomè"],
            "Tori-Bossito": ["Tori-Bossito","Avamè","Azohouè-Aliho","Azohouè-Cada","Tori-Cada"],
            "Zè": ["Zè","Adjan","Dawè","Djigbé","Hèkanmè","Koundokpoé","Tangbo","Yokpo"]
        },

        "Borgou": {
            "Bembèrèkè": ["Bembèrèkè","Beroubouay","Bouanri","Gamian","Ina"],
            "Kalalé": ["Kalalé","Basso","Bouca","Dérassi"],
            "N'Dali": ["N'Dali","Bori","Gbégourou","Ouénou","Sirarou"],
            "Nikki": ["Nikki","Biro","Gnonkourakali","Ouénou","Sérékalé"],
            "Parakou": ["1er Arrondissement","2e Arrondissement","3e Arrondissement"],
            "Pèrèrè": ["Pèrèrè","Gninsy","Guinagourou","Péonga"]
        },

        "Collines": {
            "Bantè": ["Bantè","Agoua","Akpassi","Bobè","Gouka","Koko","Lougba"],
            "Dassa-Zoumè": ["Dassa I","Dassa II","Gohomey","Kéré","Lèma","Paouignan","Soclogbo","Tré"],
            "Glazoué": ["Glazoué","Aklankpa","Assanté","Gomè","Kpakpaza","Magoumi","Sokponta","Thio"],
            "Ouèssè": ["Ouèssè","Challa-Ogoï","Djègbé","Gbanlin","Kèmon","Laminou","Odougba","Toui"],
            "Savalou": ["Savalou","Djalloukou","Doumè","Gobada","Kpataba","Lahotan","Lèma","Logozohè","Monkpa","Ottola","Ouèdo","Tchetti"],
            "Savè": ["Savè","Adido","Bèssè","Boni","Kaboua","Offè","Okpara"]
        },

        "Donga": {
            "Bassila": ["Bassila","Alédjo","Manigri","Pénéssoulou"],
            "Copargo": ["Copargo","Anandana","Pabégou","Singré"],
            "Djougou": ["Djougou I","Djougou II","Djougou III","Baréi","Bariénou","Kolokondé","Onklou","Partago","Patargo","Pélébina","Sérou"]
        },

        "Littoral": {
            "Cotonou": ["1er Arrondissement","2e Arrondissement","3e Arrondissement","4e Arrondissement","5e Arrondissement","6e Arrondissement","7e Arrondissement","8e Arrondissement","9e Arrondissement","10e Arrondissement","11e Arrondissement","12e Arrondissement","13e Arrondissement"]
        },

        "Mono": {
            "Athiémé": ["Athiémé","Adohoun","Atchannou","Dédékpoé","Kpinnou"],
            "Bopa": ["Bopa","Agbodji","Badazouin","Lobogo","Possotomè","Yégodoé"],
            "Comè": ["Comè","Agatogbo","Akodéha","Oumako"],
            "Grand-Popo": ["Grand-Popo","Adjaha","Agoué","Avloh","Sazoué"],
            "Houéyogbé": ["Houéyogbé","Dahè","Honhoué","Sè","Zoungbonou"]
        },

        "Ouémé": {
            "Adjarra": ["Adjarra I","Adjarra II","Aglogbè","Honvié","Malanhoui","Mèdédjonou"],
            "Adjohoun": ["Adjohoun","Akpadanou","Awonou","Azowlissè","Dèmè","Gangban","Kodé","Togbota"],
            "Aguégués": ["Aguégués","Avagbodji","Houédomè","Zoungamè"],
            "Akpro-Missérété": ["Akpro-Missérété","Gomè-Sota","Katagon","Vakon","Zounguè"],
            "Avrankou": ["Avrankou","Atchoukpa","Djomon","Gbozounmè","Kouti","Ouanho"],
            "Bonou": ["Bonou","Affamè","Atchonsa","Damè-Wogon","Hounviguè"],
            "Dangbo": ["Dangbo","Dékin","Gbéko","Hozin","Késsounou","Zoungue"],
            "Porto-Novo": ["1er Arrondissement","2e Arrondissement","3e Arrondissement","4e Arrondissement","5e Arrondissement"],
            "Sèmè-Kpodji": ["Sèmè-Kpodji","Aholouyèmè","Djèrègbé","Ekpè","Tohouè"]
        },

        "Plateau": {
            "Adja-Ouèrè": ["Adja-Ouèrè","Ikpinlè","Kpoulou","Massè","Oko-Akaré","Totonnoukon"],
            "Ifangni": ["Ifangni","Banigbé","Daagbé","Ko-Koumolou","Lagbé"],
            "Kétou": ["Kétou","Adakplamè","Idigny","Kpankou","Odometa"],
            "Pobè": ["Pobè","Ahoyéyé","Igana","Issaba","Towé"],
            "Sakété": ["Sakété","Aguidi","Ita-Djèbou","Takon","Yoko"]
        },

        "Zou": {
            "Abomey": ["Abomey I","Abomey II","Abomey III","Abomey IV","Abomey V","Abomey VI","Abomey VII"],
            "Agbangnizoun": ["Agbangnizoun","Adahondjigon","Adingnigon","Agonli-Houégbo","Kinta","Kpota","Sahé"],
            "Bohicon": ["Bohicon I","Bohicon II","Avogbanna","Kpassagon","Saclo","Sodohomè"],
            "Covè": ["Covè","Adogbé","Houen-Hounso","Lainta-Cogbé","Naogon"],
            "Djidja": ["Djidja","Agondji","Dan","Dohouimè","Monsourou","Mougnon","Oungbègamè","Setto","Zoukou"],
            "Ouinhi": ["Ouinhi","Dasso","Sagon","Tohoué","Zoungue"]
        }

        };

        const departement = document.getElementById("departement");
        const commune = document.getElementById("commune");
        const arrondissement = document.getElementById("arrondissement");

        for (let dep in dataBenin) {
            departement.innerHTML += `<option value="${dep}">${dep}</option>`;
        }

        departement.addEventListener("change", function () {

        commune.innerHTML = '<option value="">Choisir...</option>';
        arrondissement.innerHTML = '<option value="">Choisir...</option>';

        if (this.value) {
        for (let com in dataBenin[this.value]) {
        commune.innerHTML += `<option value="${com}">${com}</option>`;
        }
        }

        });

        commune.addEventListener("change", function () {

        arrondissement.innerHTML = '<option value="">Choisir...</option>';

        if (departement.value && this.value) {
        dataBenin[departement.value][this.value].forEach(arr => {
        arrondissement.innerHTML += `<option value="${arr}">${arr}</option>`;
        });
        }

        });

        });
</script>
     </main>

 </body>

