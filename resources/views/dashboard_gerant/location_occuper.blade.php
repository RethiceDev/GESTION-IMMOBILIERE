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
                                <h5 class="card-title">Les Biens occupés</h5>
                               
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
                                                <th scope="col">Infos de l'Occupant</th>
                                                <th scope="col">Status</th>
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
                                                    <div> </div>
                                                </td>

                                                 <td>
                                                    <div class="fw-bold text-dark"> </div>
                                                    <div class="fs-12 text-muted"> </div>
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