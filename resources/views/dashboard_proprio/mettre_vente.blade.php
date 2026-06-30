<!DOCTYPE html>
<html lang="zxx">

         @include('head');

          <style>
                /* Bloc d'erreur pour les champs invalides */
            .alert {
                background-color: rgba(255, 0, 0, 0.1); /* rouge clair semi-transparent */
                border: 1px solid rgba(255, 0, 0, 0.5); /* bordure rouge */
                color: #a00; /* texte rouge foncé */
                padding: 6px 10px;
                border-radius: 4px;
                margin-top: 5px;
                font-size: 0.875rem; /* légèrement plus petit que le texte normal */
            }

            .text-success {
                background-color: rgba(0,255, 0, 0.1); /* rouge clair semi-transparent */
                border: 1px solid rgba(0, 255, 0, 0.5); /* bordure rouge */
                color: #0a0; /* texte rouge foncé */
                padding: 6px 10px;
                border-radius: 4px;
                margin-top: 5px;
                font-size: 0.875rem; /* légèrement plus petit que le texte normal */
            }
          </style>         

<body>
     
    <!--! ================================================================ !-->
    <!--! [Start] Navigation Manu !-->
    <!--! ================================================================ !-->
    <nav class="nxl-navigation">
        @include('header');
        @include('menu_horizontal');
    </nav>
    
     <main class="nxl-container">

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
                background-color: #11ff00;       /* vert clair doux */
                color: #155724;                  /* vert foncé texte */
                border-radius: 0.25rem;
                box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                font-weight: 500;
            }
    </style>     
                  

               


    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                        <!-- Formulaire transparent avec ombre légère -->
                <div class="card shadow-lg p-4 rounded-4" 
                    style="background-color: rgba(255, 255, 255, 0.05); backdrop-filter: blur(12px); border: none;">

<form novalidate method="POST" action="{{ route('mise_en_ve') }}" enctype="multipart/form-data">
        @csrf


        
        <!-- ================= INFORMATIONS SUR LE BIEN ================= -->
        <div class="d-flex align-items-center gap-2 mt-4">
            <i class="fas fa-building text-warning" style="opacity: 0.7;"></i>
            <h5 class="mb-0 text-warning fw-bold">Informations sur le Bien</h5>
        </div>
        <hr class="border-warning border-2 w-25">

        <div class="row mt-3">
            @if(session('success'))
                    <div class="text-success">{{ session('success') }}</div>
            @endif

        <!-- TYPE BIEN -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold text-warning">Type de bien</label>
            <select class="form-select border-warning text-dark @error('type_bien') is-invalid @enderror" name="type_bien" id="typeBien">
                <option disabled {{ old('type_bien') ? '' : 'selected' }} value=""> </option>
                <option value="terrain"  name="terrain" {{ old('type_bien')=='terrain'?'selected':'' }}>Terrain</option>
                <option value="maison" name="maison" {{ old('type_bien')=='maison'?'selected':'' }}>Maison</option>
                <option value="villa" name="villa" {{ old('type_bien')=='villa'?'selected':'' }}>Villa</option>
                <option value="appartement" name="appartement" {{ old('type_bien')=='appartement'?'selected':'' }}>Appartement</option>
                <option value="immeuble" name="immeuble" {{ old('type_bien')=='immeuble'?'selected':'' }}>Immeuble</option>
            </select>
            @error('type_bien')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

        <!-- PRIX -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold text-warning">Prix souhaité (FCFA)</label>
            <input type="number" class="form-control border-warning text-dark @error('prix') is-invalid @enderror" name="prix" value="{{ old('prix') }}" required>
            @error('prix')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

        <!-- MEUBLE -->
        <div class="col-md-6 mb-3" id="blocMeuble">
            <label class="form-label fw-semibold text-warning">Meublé </label>
            <select class="form-select border-warning text-dark @error('meuble') is-invalid @enderror" name="meuble" id="meubleSelect">
                <option disabled {{ old('meuble') ? '' : 'selected' }} value=""> </option>
                <option value="oui" {{ old('meuble')=='oui'?'selected':'' }}>Oui</option>
                <option value="non" {{ old('meuble')=='non'?'selected':'' }}>Non</option>
            </select>
            @error('meuble')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

        <!-- TITRE FONCIER -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold text-warning">Titre Foncier </label>
            <select class="form-select border-warning text-dark @error('titre_foncier') is-invalid @enderror" name="titre_foncier" required>
                <option disabled {{ old('titre_foncier') ? '' : 'selected' }} value=""> </option>
                <option value="oui" {{ old('titre_foncier')=='oui'?'selected':'' }}>Oui</option>
                <option value="non" {{ old('titre_foncier')=='non'?'selected':'' }}>Non</option>
            </select>
            @error('titre_foncier')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

        <!-- SALLE DE BAIN -->
        <div class="col-md-6 mb-3" id="blocSalleBain">
            <label class="form-label fw-semibold text-warning">Salle de bain</label>
            <input type="number" class="form-control border-warning text-dark @error('nombre_salles_bain') is-invalid @enderror" name="nombre_salles_bain" value="{{ old('nombre_salles_bain') }}" id="salleInput">
            @error('nombre_salles_bain')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

            <!-- ADRESSE -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold text-warning">Adresse du bien</label>
                <input type="text" class="form-control border-warning text-dark @error('adresse') is-invalid @enderror" name="adresse" value="{{ old('adresse') }}" required>
                @error('adresse')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- ===== SECTION TERRAIN ===== -->
        <div id="sectionTerrain" class="{{ old('type_bien')=='terrain'?'':'d-none' }}">
            <div class="row mt-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-warning">Superficie (m²)</label>
                    <input type="number" class="form-control border-warning text-dark @error('superficie') is-invalid @enderror" name="superficie" value="{{ old('superficie') }}">
                    @error('superficie')
                        <div class="alert">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ===== SECTION HABITATION ===== -->
        <div id="sectionHabitation" class="{{ in_array(old('type_bien'), ['maison','villa','appartement'])?'':'d-none' }}">
            <div class="row mt-3">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold text-warning">Nombre de pièces</label>
                    <input type="number" class="form-control border-warning text-dark @error('nombre_pieces') is-invalid @enderror" name="nombre_pieces" value="{{ old('nombre_pieces') }}">
                    @error('nombre_pieces')
                        <div class="alert">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold text-warning">Surface habitable (m²)</label>
                    <input type="number" class="form-control border-warning text-dark @error('superficie_habitable') is-invalid @enderror" name="superficie_habitable" value="{{ old('superficie_habitable') }}">
                    @error('superficie_habitable')
                        <div class="alert">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ===== SECTION IMMEUBLE ===== -->
        <div id="sectionImmeuble" class="{{ old('type_bien')=='immeuble'?'':'d-none' }}">
            <div class="row mt-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-warning">Nombre d'appartements</label>
                    <input type="number" class="form-control border-warning text-dark @error('nombre_appartements') is-invalid @enderror" name="nombre_appartements" value="{{ old('nombre_appartements') }}">
                    @error('nombre_appartements')
                        <div class="alert">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- DESCRIPTION -->
        <div class="mb-3 mt-3">
            <label class="form-label fw-semibold text-warning">Description détaillée</label>
            <textarea class="form-control border-warning text-dark @error('description') is-invalid @enderror" rows="4" name="description">{{ old('description') }}</textarea>
            @error('description')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

        <!-- ===== LOCALISATION ===== -->
        <div class="row mt-3">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold text-warning">Département</label>
                <select class="form-select border-warning text-dark @error('departement') is-invalid @enderror" id="departement" name="departement" required>
                    <option disabled {{ old('departement') ? '' : 'selected' }} value="{{ old('departement') }}">Choisir...</option>
                </select>
                @error('departement')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold text-warning">Commune</label>
                <select class="form-select border-warning text-dark @error('commune') is-invalid @enderror" id="commune" name="commune" required>
                    <option disabled {{ old('commune') ? '' : 'selected' }}  value="{{ old('commune') }}">Choisir...</option>
                </select>
                @error('commune')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold text-warning">Arrondissement</label>
                <select class="form-select border-warning text-dark @error('arrondissement') is-invalid @enderror" id="arrondissement" name="arrondissement" required>
                    <option disabled {{ old('arrondissement') ? '' : 'selected' }}  value="{{ old('arrondissement') }}">Choisir...</option>
                </select>
                @error('arrondissement')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- ===== DOCUMENTS ===== -->
        <div class="row mt-3">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold text-warning">Titre foncier / acte de propriété (PDF)</label>
                <input type="file" class="form-control border-warning text-dark @error('acte_propriete') is-invalid @enderror" value="{{ old('acte_propriete') }}" name="acte_propriete">
                @error('acte_propriete')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold text-warning">Certificat de non-gage (PDF)</label>
                <input type="file" class="form-control border-warning text-dark @error('certificat_non_gage') is-invalid @enderror" value="{{ old('certificat_non_gage') }}" name="certificat_non_gage">
                @error('certificat_non_gage')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold text-warning">Plan topographique (PDF)</label>
                <input type="file" class="form-control border-warning text-dark @error('plan_topographique') is-invalid @enderror" value="{{ old('plan_topographique') }}" name="plan_topographique">
                @error('plan_topographique')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold text-warning">Quittus fiscal (PDF)</label>
                <input type="file" class="form-control border-warning text-dark @error('quitus_fiscal') is-invalid @enderror" value="{{ old('quitus_fiscal') }}" name="quitus_fiscal">
                @error('quitus_fiscal')
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- ===== PHOTOS ===== -->
        <div class="row mt-3">
            @foreach(['photo_un','photo_deux','photo_trois','photo_quatre'] as $photo)
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold text-warning">{{ ucfirst(str_replace('_',' ',$photo)) }}</label>
                <input type="file" multiple class="form-control border-warning text-dark @error($photo) is-invalid @enderror" value="{{ old('$photo') }}" name="{{ $photo }}">
                @error($photo)
                    <div class="alert">{{ $message }}</div>
                @enderror
            </div>
            @endforeach
        </div>

        <!-- ===== VIDEO ===== -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold text-warning">Video de visite</label>
            <input type="file" multiple class="form-control border-warning text-dark @error('video') is-invalid @enderror" value="{{ old('video') }}" name="video">
            @error('video')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

        <!-- ===== CONDITIONS ===== -->
        <div class="form-check mt-3">
            <input class="form-check-input border-warning @error('confirmation') is-invalid @enderror" type="checkbox" required name="confirmation" id="confirmation">
            <label class="form-check-label fw-semibold text-warning" for="confirmation">
                Je confirme être le propriétaire légal du bien.
            </label>
            @error('confirmation')
                <div class="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-warning btn-lg px-5 fw-bold">
                Mettre en vente
            </button>
        </div>

</form>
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
        const blocSurfaceHabitable = document.getElementById("blocSurfaceHabitable");
        const blocTitreFoncier = document.getElementById("blocTitreFoncier");

        const meubleSelect = document.getElementById("meubleSelect");
        const salleInput = document.getElementById("salleInput");
        const surfaceInput = document.getElementById("surfaceInput");
        const titreFoncierInput = document.getElementById("titreFoncierInput");

        function show(el) {
            if (el) el.classList.remove("d-none");
        }

        function hide(el) {
            if (el) el.classList.add("d-none");
        }

        function clearField(field) {
            if (field) {
                field.value = "";
                field.required = false;
            }
        }

        function makeRequired(field) {
            if (field) field.required = true;
        }

        function updateForm() {

            const value = typeBien.value;

            // Cacher toutes les sections
            hide(sectionHabitation);
            hide(sectionImmeuble);
            hide(sectionTerrain);

            // Affichage par défaut
            show(blocMeuble);
            show(blocSalleBain);
            show(blocSurfaceHabitable);
            show(blocTitreFoncier);

            makeRequired(meubleSelect);
            makeRequired(salleInput);
            makeRequired(surfaceInput);
            makeRequired(titreFoncierInput);

            if (value === "terrain") {
                show(sectionTerrain);

                hide(blocMeuble);
                hide(blocSalleBain);
                hide(blocSurfaceHabitable);

                clearField(meubleSelect);
                clearField(salleInput);
                clearField(surfaceInput);
            }

            else if (value === "immeuble") {
                show(sectionImmeuble);

                hide(blocMeuble);
                hide(blocSalleBain);

                clearField(meubleSelect);
                clearField(salleInput);
            }

            else if (["maison", "villa", "appartement"].includes(value)) {
                show(sectionHabitation);

                if (value === "appartement") {

                    hide(blocSalleBain);
                    hide(blocSurfaceHabitable);
                    hide(blocTitreFoncier);

                    clearField(salleInput);
                    clearField(surfaceInput);
                    clearField(titreFoncierInput);
                }
            }
        }

        if (typeBien) {
            typeBien.addEventListener("change", updateForm);
            updateForm(); // important pour refresh
        }

    });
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

