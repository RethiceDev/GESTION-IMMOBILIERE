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
    </nav>

    <main class="nxl-container">
    <div class="nxl-content">

        <div class="col-xxl-6">
            <div class="card stretch stretch-full">

                <!-- Header -->
                <div class="card-header">
                    <h5 class="card-title mb-0">Liste des Propriétaires</h5>
                </div>

                <!-- Body -->
                <div class="card-body p-0">
                    <div class="table-responsive">

                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Identifiant</th>
                                    <th>Nom</th>
                                    <th>Profil</th>
                                    <th>Date d'inscription</th>
                                    <th>Téléphone</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($pros as $pro)

                                <tr>
                                    <td class="fw-semibold">
                                        {{ $pro->id }}
                                    </td>

                                    <td>
                                        {{ $pro->nom }} {{ $pro->prenom }}
                                    </td>

                                    <td>
                                        <img src="{{ asset('assets/images/avatar/1.png') }}"
                                             width="40"
                                             class="rounded-circle"
                                             alt="profil">
                                    </td>

                                    <td>
                                        {{ $pro->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        0{{ $pro->telephone }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-center">

                                        <div class="dropdown">

                                            <button style="text-align: center" class="btn btn-light btn-sm"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">

                                                <i class="feather feather-more-horizontal"></i>
                                            </button>

                                            <ul  class="dropdown-menu dropdown-menu-end shadow">

                                                <li style="text-align: center">
                                                    <a class="dropdown-item text-warning" href="#">
                                                        <i class="feather feather-alert-triangle me-2"></i>
                                                        Avertir
                                                    </a>
                                                </li>

                                                <li style="text-align: center">
                                                    <a class="dropdown-item text-danger" href="#">
                                                        <i class="feather feather-slash me-2"></i>
                                                        Bannir
                                                    </a>
                                                </li>

                                            </ul>

                                        </div>

                                    </td>

                                </tr>

                                @empty

                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Aucun propriétaire trouvé
                                    </td>
                                </tr>

                                @endforelse
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>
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