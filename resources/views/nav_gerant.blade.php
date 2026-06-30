<nav class="nxl-navigation">:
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
                        <label>Dashboard Gérant</label>
                    </li>

                    <li class="nxl-item">
                        <a class="nxl-link" href="{{ route('dashboard_gerant') }}">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Dashboard</span>
                        </a>
                    </li>

                    
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-user"></i></span>
                            <span class="nxl-mtext">Les Utilisateurs</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a href="{{route('liste_pro')}}" class="nxl-link" href="reports-sales.html">Les Proprietaires</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="reports-leads.html">Les Clients</a></li>
                        </ul>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-home"></i></span>
                            <span class="nxl-mtext">Les Publications</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{route('les_biens_en_ventes')}}">En ventes</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{route('les_biens_en_location')}}">En Locations</a></li>
                            
                        </ul>
                    </li>
                    
                    <li class="nxl-item">
                        <a class="nxl-link" href="{{ route('historique_gerant') }}">
                            <span class="nxl-micon"><i class="fa fa-history"></i></span>
                            <span class="nxl-mtext">Historiques d'activite</span>
                        </a>
                    </li>


                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-check-circle"></i></span>
                            <span class="nxl-mtext">Valider des Postes</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a href="{{ route('poste_de_vente')}}" class="nxl-link" href="payment.html">De vente</a></li>
                            <li class="nxl-item"><a href="{{ route('poste_de_location')}}" class="nxl-link" href="invoice-view.html">De location</a></li>
                        </ul>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-users"></i></span>
                            <span class="nxl-mtext">Bien occuper</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('les_biens_vendus')}}">Vente</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('les_biens_louer')}}">Location</a></li>
                        </ul>
                    </li>

                   
                    
                </ul>
                <div class="card text-center">
                    <div class="card-body">
                        <i class="feather-sunrise fs-4 text-dark"></i>
                        <h6 class="mt-4 text-dark fw-bolder">Downloading Center</h6>
                        <p class="fs-11 my-3 text-dark">Duralux is a production ready CRM to get started up and running easily.</p>
                        <a href="https://www.themewagon.com/themes/Duralux-admin" target="_blank" class="btn btn-primary text-dark w-100">Download Now</a>
                    </div>
                </div>
            </div>
        </div>
</nav>