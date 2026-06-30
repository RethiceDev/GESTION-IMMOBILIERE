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
    <div class="main-content">
        <div class="row g-4">

            <!-- Carte principale du bien -->
            <div class="col-xxl-4 col-xl-6">
                <div class="card stretch stretch-full shadow-sm border-0">
                    <div class="card-body text-center">

                        <!-- Carrousel d'images avec badge -->
                        <div id="carouselBien" class="carousel slide mb-4 position-relative" data-bs-ride="carousel">
                            <div class="carousel-inner rounded">
                                @foreach(['photo_un','photo_deux','photo_trois','photo_quatre'] as $index => $photo)
                                    @if(!empty($vente->$photo))
                                    <div class="carousel-item @if($index == 0) active @endif">
                                        <img src="{{ asset('storage/'.$vente->$photo) }}" class="d-block w-100 rounded" style="height:250px; object-fit:cover;" alt="Photo Bien">
                                    </div>
                                    @endif
                                @endforeach
                            </div>

                            <!-- Contrôles flèches -->
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselBien" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                                <span class="visually-hidden">Précédent</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselBien" data-bs-slide="next">
                                <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                                <span class="visually-hidden">Suivant</span>
                            </button>

                            <!-- Badge vérifié -->
                            <div class="position-absolute translate-middle rounded-circle text-white bg-success" style="top: 10px; right: 10px; width: 35px; height: 35px; display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-patch-check-fill fs-5"></i>
                            </div>
                        </div>

                        <!-- Type et localisation -->
                        <h5 class="fw-bold">{{ ucfirst($vente->type_bien) }}</h5>
                        <p class="text-muted mb-4">{{ $vente->departement }} - {{ $vente->commune }} - {{ $vente->arrondissement }}</p>

                        <!-- Statistiques -->
                        <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                            <div class="flex-fill py-3 px-3 rounded border border-dashed border-gray-200 text-center">
                                <h6 class="fs-15 fw-bold">28.65K</h6>
                                <p class="fs-12 text-muted mb-0">Likes</p>
                            </div>
                            <div class="flex-fill py-3 px-3 rounded border border-dashed border-gray-200 text-center">
                                <h6 class="fs-15 fw-bold">38.85K</h6>
                                <p class="fs-12 text-muted mb-0">Signalements</p>
                            </div>
                            <div class="flex-fill py-3 px-3 rounded border border-dashed border-gray-200 text-center">
                                <h6 class="fs-15 fw-bold">43.67K</h6>
                                <p class="fs-12 text-muted mb-0">Interactions</p>
                            </div>
                        </div>

                        <!-- Informations principales -->
                        <ul class="list-unstyled mb-4 text-start">
                            <li class="d-flex justify-content-between mb-3">
                                <span class="text-muted fw-medium"><i class="feather-map-pin me-2"></i>Localisation</span>
                                <span>{{ $vente->departement }} - {{ $vente->commune }} - {{ $vente->arrondissement }}</span>
                            </li>
                            <li class="d-flex justify-content-between mb-3">
                                <span class="text-muted fw-medium"><i class="feather-calendar me-2"></i>Date de poste</span>
                                <span>{{ $vente->created_at->format('d/m/Y') }}</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted fw-medium"><i class="feather-info me-2"></i>Statut</span>
                                <span>{{ ucfirst($vente->statut) }}</span>
                            </li>
                        </ul>

                        <!-- Actions stylées -->
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="javascript:void(0);" class="btn btn-danger btn-lg w-50 shadow-sm text-uppercase fw-bold d-flex align-items-center justify-content-center">
                                <i class="feather-trash-2 me-2"></i>Supprimer
                            </a>
                            <a href="javascript:void(0);" class="btn btn-primary btn-lg w-50 shadow-sm text-uppercase fw-bold d-flex align-items-center justify-content-center">
                                <i class="feather-edit me-2"></i>Modifier
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Détails du bien -->
            <div class="col-xxl-8 col-xl-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header p-0">
                        <ul class="nav nav-tabs w-100 text-center" id="myTab" role="tablist">
                            <li class="nav-item flex-fill" role="presentation">
                                <a class="nav-link active" id="overview-tab" data-bs-toggle="tab" href="#overviewTab" role="tab">Détails</a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content p-4">
                        <div class="tab-pane fade show active" id="overviewTab" role="tabpanel">

                            <!-- Description -->
                            <div class="mb-5">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0">Description</h5>
                                    <span class="badge bg-light-primary text-primary">{{ ucfirst($vente->type_bien) }}</span>
                                </div>
                                <p>{{ $vente->description }}</p>
                            </div>

                            <!-- Détails supplémentaires -->
                            <div class="mb-5">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0">Détails supplémentaires</h5>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-light-primary">Edit</a>
                                </div>

                                @php
                                    $champsIgnorer = ['id','user_id','created_at','updated_at','acte_propriete','certificat_non_gage','plan_topographique','video','quitus_fiscal','photo_un','photo_deux','photo_trois','photo_quatre'];
                                @endphp

                                <div class="row g-2">
                                    @foreach($vente->getAttributes() as $champ => $valeur)
                                        @if(!in_array($champ, $champsIgnorer) && !is_null($valeur) && $valeur !== '')
                                            <div class="col-6">
                                                <strong>{{ ucfirst(str_replace('_',' ',$champ)) }}:</strong>
                                                <span>
                                                    @if($valeur === 1) Oui
                                                    @elseif($valeur === 0) Non
                                                    @else {{ $valeur }}
                                                    @endif
                                                </span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

<style>
    /* Boutons modifier/supprimer plus pro */
    .btn-danger, .btn-primary {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-danger:hover, .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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