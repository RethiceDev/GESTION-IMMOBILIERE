<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>IMMOSearch</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('storage/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('storage/assets/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/templatemo-villa-agency.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/animate.css')}}">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>

  </head>

  
@include('head');
<body>

  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> info@company.com</li>
            <li><i class="fa fa-map"></i> Sunny Isles Beach, FL 33160</li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <ul class="social-links">
            <li><a href="#"><i class="fab fa-facebook"></i></a></li>
            <li><a href="https://x.com/minthu" target="_blank"><i class="fab fa-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                @include('navigation')
            </div>
        </div>
    </div>
  </header>

  <!-- ***** Preloader Start ***** -->
 
  <!-- ***** Preloader End ***** -->


 <main class="container my-5">
    <div class="row g-4 align-items-stretch"> <!-- align-items-stretch force même hauteur -->

        <!-- Galerie photo + Carrousel -->
        <div class="col-lg-6 d-flex flex-column">
            <div class="card border-0 shadow-sm rounded overflow-hidden flex-fill"> <!-- flex-fill pour étirer -->
                <div class="card-body p-0 d-flex flex-column">

                    <!-- Carrousel principal -->
                    <div id="carouselBien" class="carousel slide flex-fill" data-bs-ride="carousel" style="height:100%;">
                        <div class="carousel-inner h-100">
                            @php
                                $photos = ['photo_un','photo_deux','photo_trois','photo_quatre'];
                            @endphp
                            @foreach($photos as $index => $photo)
                                @if(!empty($bien->$photo))
                                    <div class="carousel-item @if($index==0) active @endif h-100">
                                        <img src="{{ asset('storage/'.$bien->$photo) }}" 
                                             class="d-block w-100 h-100" 
                                             style="object-fit:cover;" 
                                             alt="Photo du bien">
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- Flèches -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselBien" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                            <span class="visually-hidden">Précédent</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselBien" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                            <span class="visually-hidden">Suivant</span>
                        </button>

                        <!-- Badge vérifié -->
                        <div class="position-absolute top-0 end-0 m-3 bg-success rounded-circle d-flex justify-content-center align-items-center" 
                             style="width:35px; height:35px;">
                            <i class="bi bi-patch-check-fill text-white fs-5"></i>
                        </div>
                    </div>

                    <!-- Miniatures -->
                    <div class="d-flex justify-content-center gap-2 mt-3 px-2">
                        @foreach($photos as $index => $photo)
                            @if(!empty($bien->$photo))
                                <img src="{{ asset('storage/'.$bien->$photo) }}" 
                                     class="img-thumbnail thumb-photo @if($index==0) active @endif" 
                                     style="height:80px; width:80px; object-fit:cover; cursor:pointer; transition:0.2s;" 
                                     onclick="changeCarouselPhoto({{ $index }})">
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Description et détails -->
        <div class="col-lg-6 d-flex flex-column">
            <div class="card border-0 shadow-sm rounded flex-fill p-4 d-flex flex-column justify-content-between">
                <div>

                    <!-- Description -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="fw-bold text-dark">Description</h4>
                            <span class="badge bg-primary fs-6">{{ ucfirst($bien->type_bien) }}</span>
                        </div>
                        <p class="text-secondary">{{ $bien->description }}</p>
                    </div>

                    <!-- Détails supplémentaires -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold text-dark">Détails supplémentaires</h5>
                            <a href="javascript:void(0);" class="btn btn-outline-primary btn-sm">Edit</a>
                        </div>

                        @php
                            $champsIgnorer = ['id','user_id','created_at','updated_at','acte_propriete','certificat_non_gage','plan_topographique','video','quitus_fiscal','photo_un','photo_deux','photo_trois','photo_quatre'];
                        @endphp

                        <div class="row row-cols-1 g-3">
                            @foreach($bien->getAttributes() as $champ => $valeur)
                                @if(!in_array($champ,$champsIgnorer) && !is_null($valeur) && $valeur !== '')
                                    <div class="col">
                                        <div class="d-flex justify-content-between align-items-center p-2 border rounded bg-light shadow-sm">
                                            <span class="text-dark fw-medium">{{ ucfirst(str_replace('_',' ',$champ)) }}</span>
                                            <span class="text-secondary">
                                                @if($valeur === 1) Oui
                                                @elseif($valeur === 0) Non
                                                @else {{ $valeur }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                </div>

                <!-- Boutons -->
                <div class="d-flex gap-3 mt-3">
                     @if($bien->type_operation == 'vente')
                        <a href="javascript:void(0);" class="btn btn-danger flex-fill fw-bold shadow-sm d-flex align-items-center justify-content-center" 
                        style="height:50px; font-size:1rem; transition:0.2s;">
                            <i class=""></i> Acheter Maintenant
                        </a>
                    @endif

                    @if($bien->type_operation == 'location')
                        <a href="javascript:void(0);" class="btn btn-primary flex-fill fw-bold shadow-sm d-flex align-items-center justify-content-center" 
                        style="height:50px; font-size:1rem; transition:0.2s;">
                            <i class=""></i> Louer maintenant
                        </a>
                     @endif
                </div>
            </div>
        </div>

    </div>
</main>

<style>
    /* Miniatures */
    .thumb-photo.active {
        border: 2px solid #0d6efd;
    }
    .thumb-photo:hover {
        transform: scale(1.08);
        border-color: #0d6efd;
    }

    /* Boutons pro */
    .btn-danger, .btn-primary {
        transition: transform 0.2s, box-shadow 0.2s;
        text-transform: uppercase;
    }
    .btn-danger:hover, .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    /* Carrousel flèches arrondies */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-size: 100%, 100%;
        border-radius: 50%;
    }
</style>

<script>
    function changeCarouselPhoto(index){
        const carousel = new bootstrap.Carousel(document.getElementById('carouselBien'));
        carousel.to(index);
        document.querySelectorAll('.thumb-photo').forEach((t,i) => t.classList.toggle('active', i===index));
    }
</script>


  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>Copyright © 2048 Villa Agency Co., Ltd. All rights reserved. 
        
        Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="{{asset('storage/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('storage/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/isotope.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/owl-carousel.js')}}"></script>
  <script src="{{asset('storage/assets/js/counter.js')}}"></script>
  <script src="{{asset('storage/assets/js/custom.js')}}"></script>

  </body>
</html>