<!DOCTYPE html>
<html lang="zxx">

         @include('head');


<body>

    <!--! ================================================================ !-->
    <!--! [Start] Navigation Manu !-->
    <!--! ================================================================ !-->
    <nav class="nxl-navigation">
        @include('header');
        @include('menu_horizontal');
    </nav>




<main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Customers</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">View</li>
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
                            <a href="javascript:void(0);" class="btn btn-icon btn-light-brand successAlertMessage">
                                <i class="feather-star"></i>
                            </a>
                            <a href="javascript:void(0);" class="btn btn-icon btn-light-brand">
                                <i class="feather-eye me-2"></i>
                                <span>Follow</span>
                            </a>
                            <a href="customers-create.html" class="btn btn-primary">
                                <i class="feather-plus me-2"></i>
                                <span>Create Customer</span>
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
            <!-- [ page-header ] end -->
            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <div class="col-xxl-4 col-xl-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="mb-4 text-center">
                                    <div class="wd-150 ht-150 mx-auto mb-3 position-relative">
                                        <div class="avatar-image wd-150 ht-150 border border-5 border-gray-3">
                                            <img src="{{ asset('storage/'. $bien->photo_un) }}" alt="" class="img-fluid">
                                        </div>
                                        <div class="wd-10 ht-10 text-success rounded-circle position-absolute translate-middle" style="top: 76%; right: 10px">
                                            <i class="bi bi-patch-check-fill"></i>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <a href="javascript:void(0);" class="fs-14 fw-bold d-block"> {{ $bien->type_bien }}</a>
                                        <a href="javascript:void(0);" class="fs-12 fw-normal text-muted d-block">({{ $bien->departement }} - {{ $bien->commune }} - {{ $bien->arrondissement }})</a>
                                    </div>
                                    <div class="fs-12 fw-normal text-muted text-center d-flex flex-wrap gap-3 mb-4">
                                        <div class="flex-fill py-3 px-4 rounded-1 d-none d-sm-block border border-dashed border-gray-5">
                                            <h6 class="fs-15 fw-bolder">28.65K</h6>
                                            <p class="fs-12 text-muted mb-0">Likes</p>
                                        </div>
                                        <div class="flex-fill py-3 px-4 rounded-1 d-none d-sm-block border border-dashed border-gray-5">
                                            <h6 class="fs-15 fw-bolder">38.85K</h6>
                                            <p class="fs-12 text-muted mb-0">Signalements</p>
                                        </div>
                                        <div class="flex-fill py-3 px-4 rounded-1 d-none d-sm-block border border-dashed border-gray-5">
                                            <h6 class="fs-15 fw-bolder">43.67K</h6>
                                            <p class="fs-12 text-muted mb-0">Interactions</p>
                                        </div>
                                    </div>
                                </div>
                                <ul class="list-unstyled mb-4">
                                    <li class="hstack justify-content-between mb-4">
                                        <span class="text-muted fw-medium hstack gap-3"><i class="feather-map-pin"></i>Localisation</span>
                                        <a href="javascript:void(0);" class="float-end">{{ $bien->departement }} - {{ $bien->commune }} - {{ $bien->arrondissement }}</a>
                                    </li>
                                    <li class="hstack justify-content-between mb-4">
                                        <span class="text-muted fw-medium hstack gap-3"><i class="feather-calendar"></i>Date de poste</span>
                                        <a href="javascript:void(0);" class="float-end">{{ $bien->created_at }}</a>
                                    </li>
                                    <li class="hstack justify-content-between mb-0">
                                        <span class="text-muted fw-medium hstack gap-3"><i class="feather-mail"></i>Statut</span>
                                        <a href="javascript:void(0);" class="float-end">{{ $bien->statut }}</a>
                                    </li>
                             <div class="container">
                                <div class="row md-3">
                                    <div class="col-6">
                                        <img style="height: 150px"  class="img-fluid w-100" src="{{ asset('storage/'. $bien->photo_un) }}" alt="" class="img-fluid">
                                    </div>
                                    <div class="col-6">
                                        <img style="height: 150px" class="img-fluid  w-100" src="{{ asset('storage/'. $bien->photo_deux) }}" alt="" class="img-fluid">
                                    </div>
                                    <div class="col-6">
                                        <img style="height: 150px" class="img-fluid  w-100" src="{{ asset('storage/'. $bien->photo_trois) }}" alt="" class="img-fluid">
                                    </div>
                                    <div class="col-6">
                                        <img style="height: 150px" class="img-fluid  w-100" src="{{ asset('storage/'. $bien->photo_quatre) }}" alt="" class="img-fluid">
                                    </div>
                                 </div>


                            </div>

                                </ul>
                                <div class="d-flex gap-2 text-center pt-4">
                                    <a class="w-50 btn btn-danger" href="javascript:void(0);" class="w-50 btn btn-light-brand">
                                        <i class="feather-trash-2 me-2"></i>
                                        <span>Supprimer</span>
                                    </a>
                                    <a href="javascript:void(0);" class="w-50 btn btn-primary">
                                        <i class="feather-edit me-2"></i>
                                        <span>Modifier</span>
                                    </a>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-xxl-8 col-xl-6">
                        <div class="card border-top-0">
                            <div class="card-header p-0">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item flex-fill border-top" role="presentation">
                                        <a href="javascript:void(0);" class="nav-link active" data-bs-toggle="tab" data-bs-target="#overviewTab" role="tab">Details</a>


                                </ul>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane fade show active p-4" id="overviewTab" role="tabpanel">
                                    <div class="about-section mb-5">
                                        <div class="mb-4 d-flex align-items-center justify-content-between">
                                            <h5 class="fw-bold mb-0">Description </h5>
                                            <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">{{ $bien->type_bien }}</a>
                                        </div>
                                        <p>{{ $bien->description }}</p>
                                    </div>


                                    <div class="profile-details mb-5">
                                        <div class="mb-4 d-flex align-items-center justify-content-between">
                                            <h5 class="fw-bold mb-0">Details Supplementaire:</h5>
                                            <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">Edit Profile</a>
                                        </div>
                                         @php
                                            $champsIgnorer = ['id', 'user_id', 'created_at', 'updated_at','acte_propriete','certificat_non_gage','plan_topographique', 'video','quitus_fiscal', 'photo_un', 'photo_deux', 'photo_trois', 'photo_quatre'];
                                         @endphp
                                    </div>



                                    <div class="row g-0 mb-4">
                                                @foreach($bien->getAttributes() as $champ => $valeur)

                                                    @if(!in_array($champ, $champsIgnorer) && !is_null($valeur) && $valeur !== '')

                                                        <div style="margin-bottom:8px;">
                                                            <strong>{{ ucfirst(str_replace('_', ' ', $champ)) }} :</strong>

                                                            @if($valeur === 1)
                                                                Oui
                                                            @elseif($valeur === 0)
                                                                Non
                                                            @else
                                                                {{ $valeur }}
                                                            @endif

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
            <!-- [ Main Content ] end -->
        </div>
</main>
