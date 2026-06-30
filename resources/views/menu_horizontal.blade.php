       <div class="navbar-wrapper">
            <div class="m-header">
                <a href="index.html" class="b-brand">
                    <!-- ========   change your logo hear   ============ -->
                    <img style="width: 160px;
                          height: 160px;" src="assets/images/immo.svg"  alt="" class="logo logo-lg">
                    <img style="width: 110px;
                          height: auto;" src="assets/images/immo.svg"  alt="" class="logo logo-sm">
                </a>
            </div>
            <div class="navbar-content">
                <ul class="nxl-navbar">
                    <li class="nxl-item nxl-caption">
                        <label>Espace Proprietaire</label>
                    </li>

                    <li class="nxl-item">
                        <a class="nxl-link" href="{{ route('dashboard') }}">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Dashboard</span>
                        </a>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="bi bi-plus-circle"></i></span>
                            <span class="nxl-mtext">Publier un bien</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a href="{{ route('mise_en_vente') }}" class="nxl-link" href="">En Vente</a></li>
                            <li class="nxl-item"><a href="{{ route('mise_en_loc') }}"  class="nxl-link" href="">En location</a></li>

                        </ul>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-home"></i></span>
                            <span class="nxl-mtext">Mes biens</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a href="{{ route('bien_poster')}}" class="nxl-link" href="">posté</a></li>
                            <li class="nxl-item"><a href="{{ route('bien_occuper')}}" class="nxl-link" href="">Occupé</a></li>
                            <li class="nxl-item"><a href="{{ route('bien_en_attente')}}" class="nxl-link" href="">En attente</a></li>

                        </ul>

                    </li>
                    <li class="nxl-item">
                        <a class="nxl-link" href="{{ route('notifications') }}">
                            <span class="nxl-micon"><i class="bi bi-bell"></i></span>
                            <span class="nxl-mtext">Notifications</span>
                        </a>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="bi bi-chat-dots"></i></span>
                            <span class="nxl-mtext">Messages</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="">Chat</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Email</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Tasks</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Notes</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Storage</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Calendar</a></li>
                        </ul>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-dollar-sign"></i></span>
                            <span class="nxl-mtext">Mes Transactions</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="">Payment</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Invoice View</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Invoice Create</a></li>
                        </ul>
                    </li>
                    <li class="nxl-item">
                        <a href="{{ route('historique')}}" class="nxl-link">
                            <span class="nxl-micon"><i class="fa fa-history"></i></span>
                            <span class="nxl-mtext">Historiques d'activités</span>
                        </a>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="bi bi-bar-chart"></i></span>
                            <span class="nxl-mtext">Statistiques</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="">Projects</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Projects View</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="">Projects Create</a></li>
                        </ul>
                    </li>
                    <li class="nxl-item">
                        <a href="{{ route('profil')}}" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-user"></i></span>
                            <span class="nxl-mtext">Profil</span>
                        </a>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="bi bi-box-arrow-right"></i></span>
                            <span class="nxl-mtext">Deconnexion</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>

                    </li>


                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="bi bi-robot"></i></span>
                            <span class="nxl-mtext">Assitance virtuelle</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="#!">Support</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="help-knowledgebase.html">KnowledgeBase</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="/docs/documentations">Documentations</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="card text-center">
                    <div class="card-body">
                        <i class="feather-sunrise fs-4 text-dark"></i>
                        <h6 class="mt-4 text-dark fw-bolder"> Demander un Rapport</h6>
                        <p class="fs-11 my-3 text-dark">IMMOSearch offre a chaque proprietaire la possibilité de telecharger un rapport en temps reel.</p>
                        <a href="https://www.themewagon.com/themes/Duralux-admin" target="_blank" class="btn btn-primary text-dark w-100">Telecharger</a>
                    </div>
                </div>
            </div>
        </div>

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
