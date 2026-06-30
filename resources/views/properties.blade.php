<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>IMMOSearch</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('storage/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('storage/assets/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/templatemo-villa-agency.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/animate.css')}}">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>

  </head>
<style>
    .img-container{
height:240px;
width:100%;
overflow:hidden;
}

.img-bien{
width:100%;
height:100%;
object-fit:cover;
display:block;
}
</style>
  
@include('head');
<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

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

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                   @include('navigation')
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a> / Properties</span>
          <h3>Properties</h3>
        </div>
      </div>
    </div>
  </div>

<div class="section properties">
<div class="container">

<style>

        /* fond section */
        .properties{
        background:#f5f7fa;
        padding:60px 0;
        }

        /* filtres */
        .properties-filter{
        display:flex;
        justify-content:center;
        gap:12px;
        margin-bottom:40px;
        list-style:none;
        padding:0;
        }

        .properties-filter a{
        padding:8px 20px;
        border-radius:25px;
        background:white;
        border:1px solid #ddd;
        text-decoration:none;
        color:#444;
        font-weight:500;
        transition:0.3s;
        }

        .properties-filter a:hover,
        .properties-filter .is_active{
        background:#0d6efd;
        color:white;
        border-color:#0d6efd;
        }

        /* carte */
        .property-card{
        border:none;
        border-radius:14px;
        overflow:hidden;
        background:white;
        transition:0.3s;
        }

        .property-card:hover{
        transform:translateY(-6px);
        box-shadow:0 12px 30px rgba(0,0,0,0.15);
        }

        /* image */
        .property-img{
        width:100%;
        height:250px;
        object-fit:cover;
        }

        /* badge */
        .property-badge{
        position:absolute;
        top:15px;
        left:15px;
        background:#0d6efd;
        color:white;
        font-size:12px;
        padding:6px 12px;
        border-radius:20px;
        }

        /* bouton favoris */
        .property-fav{
        position:absolute;
        top:15px;
        right:15px;
        background:white;
        width:35px;
        height:35px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        box-shadow:0 3px 8px rgba(0,0,0,0.2);
        cursor:pointer;
        }

        /* prix */
        .property-price{
        font-size:22px;
        font-weight:700;
        color:#198754;
        }

        /* info */
        .property-info{
        font-size:14px;
        color:#6c757d;
        }

        .property-info i{
        color:#0d6efd;
        margin-right:5px;
        }

        /* boutons */
        .property-actions .btn{
        font-size:13px;
        border-radius:6px;
        }

</style>


<style>

      /* Alignement et taille des boutons */
        .auth-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 10px 15px;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        transition: background-color 0.3s;
        margin-bottom: 10px;
        }

        .auth-btn svg {
        width: 20px;  /* Ajuste la taille de l'icône */
        height: 20px;
        }

        .auth-btn span {
        font-size: 14px;
        font-weight: 600;
        color: #333;
        }

        .auth-btn:hover {
        background-color: #f1f1f1;
        }

        /* Style spécifique pour chaque bouton */
        .google-btn {
        background-color: #ffffff;
        border: 1px solid #dbdbdb;
        }

        .google-btn svg path:nth-child(1) {
        fill: #ea4335;
        }

        .google-btn svg path:nth-child(2) {
        fill: #4285f4;
        }

        .github-btn {
        background-color: #333;
        color: #fff;
        border: 1px solid #333;
        }

        .github-btn svg path {
        fill: #fff;
        }

        .facebook-btn {
        background-color: #1877f2;
        color: #fff;
        border: 1px solid #1877f2;
        }

        .facebook-btn svg path {
        fill: #fff;
        }

            .alert-error {
                background-color: #fff2f2;
                color: #d93025;
                border: 1px solid #f5c2c2;
                padding: 8px 12px;
                border-radius: 8px;
                margin-top: 6px;
                font-size: 14px;
                animation: fadeIn 0.3s ease-in-out;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-3px); }
                to { opacity: 1; transform: translateY(0); }
            }

            input.is-invalid {
                border-color: #d93025 !important;
                background-color: #fff8f8;
            }
</style>


<ul class="properties-filter">
<li><a class="is_active" href="#!" data-filter="*">Tous</a></li>
<li><a href="#!" data-filter=".adv">Appartement</a></li>
<li><a href="#!" data-filter=".str">Villa</a></li>
<li><a href="#!" data-filter=".rac">Penthouse</a></li>
</ul>


<div class="row g-4">

@foreach ($biens as $bien)

        <div class="col-lg-4 col-md-6">

        <div class="card property-card h-100">

        <!-- image -->
        <div class="position-relative">

        <img src="{{ asset('storage/'.$bien->photo_un) }}" 
        class="property-img"
        alt="bien">

        <span class="property-badge">
        {{ $bien->type_bien }} en {{ $bien->type_operation }}
        </span>

        <div class="property-fav">
            <button class="btn-like" data-id="{{ $bien->id }}">
                <i class="bi bi-heart"></i>
                <span class="like-count">{{ $bien->likes }}</span>
            </button>
        </div>

        <style>
            .property-fav .btn-like {
                background: none;
                border: none;
                cursor: pointer;
                color: #dc3545;
                display: flex;
                align-items: center;
                gap: 5px;
                font-size: 1rem;
                transition: transform 0.2s;
            }

            .property-fav .btn-like:hover {
                transform: scale(1.2);
            }
        </style>

        <script>

                document.addEventListener('DOMContentLoaded', function() {
                document.body.addEventListener('click', function(e) {
                const button = e.target.closest('.btn-like');
                if (!button) return;

                if(button.disabled) return;
                button.disabled = true;

                const bienId = button.dataset.id;
                const likeCountEl = button.querySelector('.like-count');
                const icon = button.querySelector('i');

                fetch(`/bien/${bienId}/like-toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success){
                        likeCountEl.textContent = data.likes;
                        if(data.liked){
                            icon.classList.add('bi-heart-fill');
                            icon.classList.remove('bi-heart');
                        } else {
                            icon.classList.add('bi-heart');
                            icon.classList.remove('bi-heart-fill');
                        }

                        // petite animation
                        icon.style.transform = 'scale(1.3)';
                        setTimeout(() => icon.style.transform = 'scale(1)', 200);
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => console.error(err))
                .finally(() => button.disabled = false);
                });
            });

       </script>
        </div>


        <div class="card-body d-flex flex-column">

        <div class="property-price mb-2">
        <i class="bi bi-cash-coin"></i>
        {{ number_format($bien->prix,0,',',' ') }} F
        </div>


        <div class="property-info mb-3">

        <div class="mb-2">
        <i class="bi bi-geo-alt-fill"></i>
        {{ $bien->commune }}, {{ $bien->departement }}
        </div>

        <div class="mb-2">
        <i class="bi bi-calendar-event"></i>
        {{ $bien->created_at->format('d M Y') }}
        </div>

        <div>
        <i class="bi bi-chat-dots"></i>
        Discuter
        </div>

        </div>


        <div class="property-actions mt-auto d-flex gap-2">

        <a href="{{ route('plus', $bien->id) }}" 
        class="btn btn-outline-primary btn-sm w-100">
        <i class="bi bi-eye"></i> Voir
        </a>

        @if($bien->type_operation == 'vente')
        <a href="#" class="btn btn-success btn-sm w-100">
        <i class="bi bi-cart"></i> Acheter
        </a>
        @endif

        @if($bien->type_operation == 'location')
<button class="btn btn-warning w-100 louerBtn">
<i class="bi bi-house-door"></i> Louer
</button>
@endif

        </div>

        </div>

        </div>

        </div>

@endforeach

</div>

</div>
</div>
<!-- Pagination -->
<div class="row">
<div class="col-lg-12">



</div>
</div>

   
  

</body>





<!-- Modal unique -->
<div class="modal fade" id="louerModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content p-3">

<div class="modal-header border-0 pb-0">
<h5 class="modal-title">Questionnaire de location</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<!-- Étape 1 -->
<div class="step step-1">
<p>Avez-vous déjà effectué une visite en présentiel ?</p>
<div class="d-flex gap-2">
<button class="btn btn-outline-primary w-50 next-btn">Oui</button>
<button class="btn btn-outline-secondary w-50 next-btn">Non</button>
</div>
</div>

<!-- Étape 2 -->
<div class="step step-2 d-none">
<p>Êtes-vous locataire ou propriétaire ?</p>
<div class="d-flex gap-2">
<button class="btn btn-outline-primary w-50 next-btn">Locataire</button>
<button class="btn btn-outline-secondary w-50 next-btn">Propriétaire</button>
</div>
</div>

<!-- Étape 3 -->
<div class="step step-3 d-none text-center">

    <p class="text-center fw-semibold">Inscrivez-vous pour finaliser cette opération</p>

<div class="mt-3">
 <form method="post" action="{{ route('enregistrement_client') }}">
    @csrf
     @if(session('success'))
                    <div class="text-success">{{ session('success') }}</div>
            @endif

        <!-- Nom -->
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <div class="input-group">
            <span class="input-group-text bg-white">
                <i class="bi bi-person"></i>
            </span>
            <input name="nom" type="text" class="form-control" placeholder="Entrez votre nom">
            @error('nom')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Prénom -->
    <div class="mb-3">
        <label class="form-label">Prénom</label>
        <div class="input-group">
            <span class="input-group-text bg-white">
                <i class="bi bi-person-badge"></i>
            </span>
            <input name="prenom" type="text" class="form-control" placeholder="Entrez votre prénom">
            @error('prenom')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Téléphone -->
    <div class="mb-3">
        <label class="form-label">Numéro de téléphone</label>
        <div class="input-group">
            <span class="input-group-text bg-white">
                🇧🇯 +229 01
            </span>
            <input name="telephone" type="tel" class="form-control" placeholder=" 00 00 00 00">
            @error('telephone')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white">
                <i class="bi bi-envelope"></i>
            </span>
            <input name="email" type="email" class="form-control" placeholder="exemple@email.com">
            @error('email')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

     <!-- Pass -->
    <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <div class="input-group">
            <span class="input-group-text bg-white">
                <i class="bi bi-lock"></i>
            </span>
            <input name="password" type="password" class="form-control" placeholder="mot de passe">
            @error('password')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Bouton -->
    <input class="btn btn-primary w-100 next-btn" type="submit" value="S'inscrire">
    
 </form>
    

</div>

<style>
.form-control{
    border-radius:10px;
    padding:10px;
}

.input-group-text{
    border-radius:10px 0 0 10px;
}

.btn-primary{
    border-radius:10px;
    padding:10px;
    font-weight:600;
}

.form-label{
    font-weight:500;
}
</style>

</div>

<style>
.next-btn img{
    transition:0.3s;
}

.next-btn:hover img{
    transform:scale(1.15);
}
</style>
</div>

</div>
</div>
</div>
</div>

<style>
#louerModal .fade-in { animation: fadeIn 0.3s ease forwards; }
#louerModal .fade-out { animation: fadeOut 0.2s ease forwards; }

@keyframes fadeIn {
from {opacity:0; transform:translateY(10px);}
to {opacity:1; transform:translateY(0);}
}

@keyframes fadeOut {
from {opacity:1; transform:translateY(0);}
to {opacity:0; transform:translateY(-10px);}
}
</style>

<script>

document.addEventListener("DOMContentLoaded", function(){

const modalEl = document.getElementById('louerModal');
const modal = new bootstrap.Modal(modalEl);

const steps = modalEl.querySelectorAll('.step');
let currentStep = 0;

function openModal(){
currentStep = 0;
steps.forEach((s,i)=> s.classList.toggle('d-none', i!==0));
modal.show();
}

// 🔴 CORRECTION ICI : tous les boutons
document.querySelectorAll('.louerBtn').forEach(btn=>{
btn.addEventListener('click', function(e){
e.preventDefault();
openModal();
});
});

modalEl.querySelectorAll('.next-btn').forEach(btn=>{
btn.addEventListener('click', function(){

steps[currentStep].classList.add('fade-out');

setTimeout(()=>{

steps[currentStep].classList.add('d-none');
steps[currentStep].classList.remove('fade-out');

currentStep++;

if(currentStep < steps.length){
steps[currentStep].classList.remove('d-none');
steps[currentStep].classList.add('fade-in');

setTimeout(()=>{
steps[currentStep].classList.remove('fade-in')
},300);
}

},200);

});
});

});
</script>








  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="{{asset('storage/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('storage/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/isotope.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/owl-carousel.js')}}"></script>
  <script src="{{asset('storage/assets/js/counter.js')}}"></script>
  <script src="{{asset('storage/assets/js/custom.js')}}"></script>
</html>