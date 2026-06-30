<!DOCTYPE html>
<html lang="zxx">

         @include('head');


<body>

    <style>

        .bien-card {
            transition: all 0.35s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .bien-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.5), rgba(0,0,0,0.1));
        }

    </style>
    <!--! ================================================================ !-->
    <!--! [Start] Navigation Manu !-->
    <!--! ================================================================ !-->
    <nav class="nxl-navigation">
        @include('header');
        @include('menu_horizontal');
    </nav>

  
<style>
    /* Pagination centrée et stylée */
    .pagination {
        border-radius: 50px;
        overflow: hidden;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        padding: 0.2rem 0.5rem;
        background-color: #fff;
    }

    .pagination .page-item .page-link {
        border-radius: 50px;
        margin: 0 3px;
        color: #800000; /* Rouge vin */
        border: 1px solid #800000;
        min-width: 40px;
        text-align: center;
        transition: all 0.3s;
    }

    .pagination .page-item.active .page-link {
        background-color: #800000;
        color: #fff;
        border-color: #800000;
    }

    .pagination .page-item .page-link:hover {
        background-color: #800000;
        color: #fff;
        border-color: #800000;
    }

    .pagination .page-item.disabled .page-link {
        color: #ccc;
        border-color: #ccc;
        pointer-events: none;
        cursor: not-allowed;
    }
</style>



    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Payment</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">Payment</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Back</span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                            <a href="javascript:void(0);" class="btn btn-icon btn-light-brand" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="feather-bar-chart"></i>
                            </a>



                            <a href="invoice-create.html" class="btn btn-primary">
                                <i class="feather-plus me-2"></i>
                                <span>Poster un bien</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div id="collapseOne" class="accordion-collapse collapse page-header-collapse">
                <div class="accordion-body pb-2">

                </div>
            </div>
            <!-- [ page-header ] end -->
            <!-- [ Main Content ] start -->

            <!-- [ Main Content ] end -->
        </div>


           <div class="container py-5">
                <div class="row g-4">

             @foreach($biens as $bien)
                                <div class="col-sm-6 col-lg-4 d-flex"> <!-- d-flex pour que la carte prenne toute la hauteur de la colonne -->

                                    <div class="card bien-card border-0 rounded-4 overflow-hidden flex-fill"> <!-- flex-fill pour remplir la colonne -->

                                        {{-- Image avec overlay --}}
                                        <div class="position-relative">
                                            <img src="{{ asset('storage/'.$bien->photo_un) }}"
                                                class="w-100"
                                                style="height:250px; object-fit:cover;"
                                                alt="Photo du bien">

                                            {{-- Overlay sombre --}}
                                            <div class="overlay"></div>

                                            {{-- Statut vert --}}
                                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm">
                                                {{ $bien->statut }}
                                            </span>

                                            {{-- Type opération --}}
                                            <span class="badge bg-light text-dark position-absolute bottom-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm">
                                                {{ $bien->type_operation }}
                                            </span>

                                            
                                        </div>

                                        {{-- Contenu --}}
                                        <div class="card-body d-flex flex-column p-4">

                                            <h5 class="fw-bold mb-2">
                                                {{ $bien->type_bien }}
                                            </h5>


                                        <div style="display: flex">

                                            <p style="width: 50%" class="text-muted small mb-4">
                                                <i class="feather-map-pin me-2"></i>
                                                {{ $bien->arrondissement }}
                                            </p>

                                            <p style="width: 50%" class="text-muted small mb-4">
                                                <i class="fa fa-history me-2"></i>
                                                 Les Transactions
                                            </p>
                                            
                                        </div>
                                           

                                            <div class="mt-auto">
                                                <a href="{{ route('details', $bien->id) }}"
                                                class="btn btn-danger w-100 rounded-pill py-2">
                                                    Voir les détails
                                                </a>
                                            </div>

                                        </div>

                                    </div>

                                </div>
                @endforeach

                <div class="mt-4 d-flex justify-content-center">
                                {{ $biens->links('pagination::bootstrap-4') }}
                </div>

    </div>
</div>                          
        
   </main>

 </body>

