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
                    <div class="nxl-content">
                        <div class="card stratch">
                            <div class="card-header">
                                <h5 class="card-title">Les Biens en ventes</h5>
                               
                                <a class="btn btn-md btn-light-brand" data-bs-toggle="dropdown" data-bs-offset="0, 10" data-bs-auto-close="outside">
                                    <i class="feather-filter me-2"></i>
                                    <span>Filtrer</span>
                                </a>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive project-report-table">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Identifiant</th>
                                                <th scope="col">Photo</th>
                                                <th scope="col">Loyer/Mois</th>
                                                <th scope="col">Infos du proprietaire</th>
                                                <th scope="col">Action</th>
                                                <th scope="col" class="text-end">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           @foreach ($locations as $location )
                                               <tr>
                                                      <td><span class="fw-bold text-dark">{{$location->id}}</span></td>

                                                <td>
                                                    <div class="hstack gap-4">
                                                        <div class="avatar-image ounded">
                                                            <img src="{{ asset('storage/'.$location->photo_un) }}" alt="" class="img-fluid">
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold text-dark">{{$location->arrondissement}}</div>
                                                            <div class="fs-12 text-muted">{{$location->departement}},{{$location->commune}}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="fw-bold text-dark">{{$location->loyer}} F</span></td>
                                                <td>
                                                    <div class="fw-bold text-dark">0{{$location->user->telephone}}</div>
                                                    <div class="fs-12 text-muted">{{$location->user->nom}} {{$location->user->prenom}}</div>
                                                </td>
                                               
                                                <td>
                                                    <div>
                                                        <button type="button" style="border: none" class="md bg-danger text-white" 
                                                                data-bs-toggle="modal" data-bs-target="#souscrireModal">
                                                            Souscrire
                                                        </button>
                                                    </div>
                                                </td>


                                                
                                                <td>
                                                    <a href="{{route('details_biens',$location->id)}}" class="avatar-text avatar-md ms-auto"><i class="feather-arrow-right"></i></a>
                                                </td>
                                            </tr>
                                           
                                           @endforeach 
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                </main>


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

<!-- Modal Souscrire -->
<div class="modal fade" id="souscrireModal" tabindex="-1" aria-labelledby="souscrireModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="souscrireModalLabel">Informations du Souscripteur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form id="souscrireForm">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
          </div>
          <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" class="form-control" id="telephone" name="telephone">
          </div>
          <div class="mb-3">
            <label for="details" class="form-label">Détails supplémentaires</label>
            <textarea class="form-control" id="details" name="details" rows="3"></textarea>
          </div>
        </form>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" form="souscrireForm" class="btn btn-primary">Valider</button>
      </div>
      
    </div>
  </div>
</div>