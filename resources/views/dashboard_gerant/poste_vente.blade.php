<!DOCTYPE html>
<html lang="zxx">

@include('head');

<body>
    <!--! ================================================================ !-->
    <!--! [Start] Navigation Manu !-->
    <!--! ================================================================ !-->
   

@include('nav_gerant');

    <!--! ================================================================ !-->
    <!--! [End]  Navigation Manu !-->
    <!--! ================================================================ !-->
    <!--! ================================================================ !-->
    <!--! [Start] Header !-->
    <!--! ================================================================ !-->
   @include('header');

                <main class="nxl-container">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
    <div class="nxl-content">

        <div class="card shadow-sm">

            <!-- Header -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Les Postes de Ventes</h5>

                <button class="btn btn-light-primary btn-sm">
                    <i class="feather-filter me-2"></i>
                    Filtrer
                </button>
            </div>

            <!-- Body -->
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Photo / Localisation</th>
                                <th>Type</th>
                                <th>Prix de vente</th>
                                <th>Propriétaire</th>
                                <th>Actions</th>
                                <th class="text-center">Détails</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach ($ventes as $vente)

                        <tr>

                            <!-- ID -->
                            <td>
                                <span class="fw-bold text-dark">
                                    #{{ $vente->id }}
                                </span>
                            </td>

                            <!-- Photo + localisation -->
                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    <img src="{{ asset('storage/'.$vente->photo_un) }}"
                                         width="60"
                                         height="60"
                                         class="rounded"
                                         style="object-fit:cover">

                                    <div>
                                        <div class="fw-semibold">
                                            {{ $vente->arrondissement }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $vente->departement }},
                                            {{ $vente->commune }}
                                        </small>
                                    </div>

                                </div>
                            </td>

                             <td>
                                <span class="fw-bold text-dark">
                                    #{{ $vente->type_bien }}
                                </span>
                            </td>

                            <!-- Prix -->
                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($vente->prix) }} F
                                </span>
                            </td>

                            <!-- Propriétaire -->
                            <td>

                                <div class="fw-semibold">
                                    {{ $vente->user->nom }} {{ $vente->user->prenom }}
                                </div>

                                <small class="text-muted">
                                    📞 0{{ $vente->user->telephone }}
                                </small>

                            </td>

                            <!-- Statut -->
                               <td class="text-center d-flex justify-content-center gap-2">
                                    <!-- Valider -->
                                    <form action="{{ route('validation_vente', $vente->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success me-1">
                                            <i class="feather-check-circle"></i>
                                        </button>
                                    </form>

                                    <!-- Refuser -->
                                    <button type="button" class="btn btn-sm btn-danger btn-refuser" data-id="{{ $vente->id }}">
                                        <i class="feather-x-circle"></i>
                                    </button>
                                </td>

                            <!-- Détails -->
                            <td class="text-center">

                                <a href="{{ route('details_biens',$vente->id) }}"
                                   class="btn btn-sm btn-primary">

                                    <i class="feather-eye me-1"></i>
                                    Analyser Les infos

                                </a>

                            </td>

                        </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</main>

<!-- Modal Refus sans flou -->
<div id="modalRefusContainer" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; z-index:9999; pointer-events:none;">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; border-radius:0.5rem; max-width:500px; width:90%; box-shadow:0 .5rem 1rem rgba(0,0,0,.3); pointer-events:auto; animation:fadeIn 0.2s;">
        <div class="d-flex justify-content-between align-items-center p-3 bg-danger text-white rounded-top">
            <h5 class="mb-0">Refuser le bien</h5>
            <button id="closeModalBtn" class="btn-close btn-close-white"></button>
        </div>
        <form id="formRefus" method="POST">
            @csrf
            <div class="p-3">
                <div class="mb-3">
                    <label for="motifRefus" class="form-label">Motif du refus</label>
                    <textarea class="form-control" id="motifRefus" name="motif" rows="4" placeholder="Entrez le motif..." required></textarea>
                </div>
            </div>
            <div class="d-flex justify-content-end p-3 border-top">
                <button type="button" id="cancelModalBtn" class="btn btn-secondary me-2">Annuler</button>
                <button type="submit" class="btn btn-danger"><i class="feather-send me-1"></i> Envoyer</button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
</style>

<script>
// Ouvrir modal et changer action du formulaire
document.querySelectorAll('.btn-refuser').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const modal = document.getElementById('modalRefusContainer');
        document.getElementById('formRefus').action = '/refuser/' + id;
        modal.style.display = 'block';
    });
});

// Fermer modal
['closeModalBtn','cancelModalBtn'].forEach(id => {
    document.getElementById(id).addEventListener('click', () => {
        document.getElementById('modalRefusContainer').style.display = 'none';
        document.getElementById('formRefus').reset();
    });
});
</script>

<!-- Modal Refus Flottant -->
<div id="modalRefusContainer" class="d-none">
    <div class="modal-refus-backdrop"></div>
    <div class="modal-refus">
        <div class="modal-header bg-danger text-white rounded-top">
            <h5 class="modal-title">Refuser le bien</h5>
            <button class="btn-close btn-close-white close-modal"></button>
        </div>
        <form id="formRefus" method="POST">
            @csrf
            <div class="modal-body p-3">
                <div class="mb-3">
                    <label for="motifRefus" class="form-label">Motif du refus</label>
                    <textarea class="form-control" id="motifRefus" name="motif" rows="4" placeholder="Entrez le motif..." required></textarea>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary close-modal">Annuler</button>
                <button type="submit" class="btn btn-danger"><i class="feather-send me-1"></i> Envoyer</button>
            </div>
        </form>
    </div>
</div>

<style>
#modalRefusContainer { position: fixed; top:0; left:0; width:100%; height:100%; display:none; z-index:1050; }
.modal-refus-backdrop { position:absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4); }
.modal-refus { position: absolute; top:50%; left:50%; transform: translate(-50%, -50%); background:#fff; border-radius:.5rem; max-width:500px; width:90%; z-index:2; box-shadow:0 .5rem 1rem rgba(0,0,0,.3); }
</style>

<script>
const modalContainer = document.getElementById('modalRefusContainer');
const formRefus = document.getElementById('formRefus');

// Ouvrir modal avec ID dynamique
document.querySelectorAll('.btn-refuser').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        formRefus.action = '/refuser/' + id;
        modalContainer.style.display = 'block';
    });
});

// Fermer modal
modalContainer.querySelectorAll('.close-modal').forEach(btn => {
    btn.addEventListener('click', () => {
        modalContainer.style.display = 'none';
        formRefus.reset();
    });
});
</script>

<!-- Modal Refus Flottant (custom, pas de flou) -->
<div id="modalRefusContainer" class="d-none">
    <div class="modal-refus-backdrop"></div>
    <div class="modal-refus">
        <div class="modal-header bg-danger text-white rounded-top">
            <h5 class="modal-title">Refuser le bien</h5>
            <button class="btn-close btn-close-white close-modal"></button>
        </div>
        <form id="formRefus" method="POST">
            @csrf
            <div class="modal-body p-3">
                <div class="mb-3">
                    <label for="motifRefus" class="form-label">Motif du refus</label>
                    <textarea class="form-control" id="motifRefus" name="motif" rows="4" placeholder="Entrez le motif..." required></textarea>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary close-modal">Annuler</button>
                <button type="submit" class="btn btn-danger"><i class="feather-send me-1"></i> Envoyer</button>
            </div>
        </form>
    </div>
</div>

<!-- Styles -->
<style>
/* Masque le conteneur par défaut */
#modalRefusContainer { position: fixed; top:0; left:0; width:100%; height:100%; display:none; z-index:1050; }

/* Fond sombre léger mais pas flou */
.modal-refus-backdrop {
    position:absolute;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.4);
}

/* Modal flottant */
.modal-refus {
    position: absolute;
    top:50%; left:50%;
    transform: translate(-50%, -50%);
    background:#fff;
    border-radius:0.5rem;
    max-width:500px;
    width:90%;
    z-index:2;
    box-shadow:0 0.5rem 1rem rgba(0,0,0,0.3);
}
</style>

<!-- JS -->
<script>
document.querySelectorAll('.btn-refuser').forEach(btn => {
    btn.addEventListener('click', e => {
        const id = btn.dataset.id;
        const container = document.getElementById('modalRefusContainer');
        const form = document.getElementById('formRefus');
        // change l'action du formulaire dynamiquement
        form.action = '/refuser/' + id;
        container.style.display = 'block';
    });
});
document.querySelectorAll('.close-modal').forEach(btn => {
    btn.addEventListener('click', e => {
        document.getElementById('modalRefusContainer').style.display = 'none';
    });
});
</script>

<!-- CSS pour éviter tout flou / overlay -->
<style>
.modal-backdrop {
    display: none !important;
}
</style>
<!-- CSS pour désactiver le flou -->
<style>
.modal-backdrop {
    display: none !important;
}

.modal.fade {
    transition: none !important;
}
</style>
<!-- CSS pour enlever totalement le flou -->
<style>
    /* Supprime complètement le backdrop flou */
    .modal-backdrop {
        display: none !important;
    }
</style>
<!-- Supprime l’effet flou de toutes les modals -->
<style>
    .modal-backdrop.show {
        display: none !important;
    }
</style>

<!-- Custom CSS pour enlever flou lors de l'ouverture de modal -->
<style>
    .modal-backdrop.show {
        backdrop-filter: none !important;
        opacity: 0.5 !important;
    }
</style>

    <script src="assets/vendors/js/vendors.min.js"></script>
    <!-- vendors.min.js {always must need to be top} -->
    <script src="assets/vendors/js/daterangepicker.min.js"></script>
    <script src="assets/vendors/js/apexcharts.min.js"></script>
    <script src="assets/vendors/js/jquery.time-to.min.js "></script>
    <script src="assets/vendors/js/circle-progress.min.js"></script>
    <!--! END: Vendors JS !-->
    <!--! BEGIN: Apps Init  !-->
    <script src="assets/js/common-init.min.js"></script>
    <script src="assets/js/analytics-init.min.js"></script>
    <!--! END: Apps Init !-->
    <!--! BEGIN: Theme Customizer  !-->
    <script src="assets/js/theme-customizer-init.min.js"></script>
    <!--! END: Theme Customizer !-->

</body>

   