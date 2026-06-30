<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>IMMOSearch</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('storage/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"/>
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('storage/assets/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/templatemo-villa-agency.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/animate.css')}}">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>

    <!-- Style personnalisé pour les erreurs -->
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

  </head>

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
          <span class="breadcrumb"><a href="#">Home</a> / Poster un Bien</span>
          <h3>Inscription</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
   
        <div class="col-lg-6">
          <form id="contact-form" method="post" action="{{route('enregistrement')}}">
            @csrf
            <div class="row">

             <!-- Correction largeur intl-tel-input -->
                <style>
                .iti {
                    width: 100% !important;
                }
                </style>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"/>

<div class="row">

  <!-- NOM -->
  <div class="col-lg-12 mb-3">
    <label for="nom" class="form-label fw-semibold d-block mb-2">Nom</label>
    <input type="text"
           name="nom"
           id="nom"
           placeholder="Votre nom..."
           value="{{ old('nom') }}"
           class="form-control rounded-3 @error('nom') is-invalid @enderror"
           style="height:50px;">
    @error('nom')
      <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
  </div>

  <!-- PRENOM -->
  <div class="col-lg-12 mb-3">
    <label for="prenom" class="form-label fw-semibold d-block mb-2">Prénom</label>
    <input type="text"
           name="prenom"
           id="prenom"
           placeholder="Votre prénom..."
           value="{{ old('prenom') }}"
           class="form-control rounded-3 @error('prenom') is-invalid @enderror"
           style="height:50px;">
    @error('prenom')
      <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
  </div>

  <!-- TELEPHONE -->
  <div class="col-lg-12 mb-3">
    <label for="telephone" class="form-label fw-semibold d-block mb-2">Téléphone</label>

    <input type="tel"
           id="telephone"
           name="telephone"
           value="{{ old('telephone') }}"
           class="form-control rounded-3 @error('telephone') is-invalid @enderror"
           style="height:50px; width:100%;">

    <input type="hidden" name="full_phone" id="full_phone">

    

    @error('telephone')
      <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
  </div> <br>

  <!-- EMAIL -->
  <div class="col-lg-12 mb-3">
    <label for="email" class="form-label fw-semibold d-block mb-2">Adresse Email</label>
    <input type="email"
           name="email"
           id="email"
           placeholder="Votre email..."
           value="{{ old('email') }}"
           class="form-control rounded-3 @error('email') is-invalid @enderror"
           style="height:50px;">
    @error('email')
      <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
  </div>

  <!-- MOT DE PASSE -->
  <div class="col-lg-12 mb-3">
    <label for="password" class="form-label fw-semibold d-block mb-2">Mot de passe</label>
    <input type="password"
           name="password"
           id="password"
           placeholder="Votre mot de passe..."
           class="form-control rounded-3 @error('password') is-invalid @enderror"
           style="height:50px;">
    @error('password')
      <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
  </div>

</div>
              
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">S'inscrire</button>
                </fieldset>
              </div> <br><br><br>

               

                <a href="" class="auth-btn google-btn">
  <svg viewBox="0 0 48 48">
    <g>
      <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
      <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
      <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
      <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
    </g>
  </svg>
  <span>Continuer avec Google</span>
</a>

<a href="" class="auth-btn github-btn">
  <svg viewBox="0 0 24 24" fill="black">
    <path d="M12 .5C5.65.5.5 5.65.5 12c0 5.1 3.3 9.4 7.9 10.9.6.1.8-.3.8-.6v-2.1c-3.2.7-4-1.4-4-1.4-.5-1.1-1.2-1.4-1.2-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1.9 1.5 2.4 1.1 3 .8.1-.7.3-1.1.6-1.4-2.6-.3-5.3-1.3-5.3-5.9 0-1.3.5-2.4 1.2-3.3-.1-.3-.5-1.5.1-3.1 0 0 1-.3 3.3 1.2a11.3 11.3 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.6 1.6.2 2.8.1 3.1.8.9 1.2 2 1.2 3.3 0 4.6-2.7 5.6-5.3 5.9.3.3.6.9.6 1.9v2.8c0 .3.2.7.8.6A10.97 10.97 0 0 0 23.5 12c0-6.35-5.15-11.5-11.5-11.5z"/>
  </svg>
  <span>Continuer avec GitHub</span>
</a>

<a href="" class="auth-btn facebook-btn">
  <svg height="22" viewBox="0 0 48 48" fill="#1877F2">
    <path d="M24 4C12.95 4 4 12.95 4 24s8.95 20 20 20 20-8.95 20-20S35.05 4 24 4zm2 20h-3v12h-5V24h-3v-4h3v-2c0-3.1 1.72-6 6.5-6h3.5v4h-2c-1.4 0-1.5.5-1.5 1.5v2h4.5l-.5 4z"/>
  </svg>
  <span>Continuer avec Facebook</span>
</a>

          </form>
        </div>
                
      </div>
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>
          Copyright © 2048 Villa Agency Co., Ltd. All rights reserved. 
          Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a>
        </p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="{{asset('storage/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('storage/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/isotope.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/owl-carousel.js')}}"></script>
  <script src="{{asset('storage/assets/js/counter.js')}}"></script>
  <script src="{{asset('storage/assets/js/custom.js')}}"></script>




  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const input = document.querySelector("#telephone");
  const form = document.querySelector("#contact-form");

  const iti = window.intlTelInput(input, {
    initialCountry: "bj",
    onlyCountries: ["bj"],
    separateDialCode: true,
    nationalMode: true,
    autoPlaceholder: "off",
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
  });

  // Préremplir 01 au focus si vide
  input.addEventListener("focus", function () {
    if (input.value.trim() === "") {
      input.value = "01 ";
    }
  });

  // Formatage automatique : 01 90 00 00 00
  input.addEventListener("input", function () {

    // Supprime tout sauf chiffres
    let numbers = input.value.replace(/\D/g, "");

    // Forcer à commencer par 01
    if (!numbers.startsWith("01")) {
      numbers = "01" + numbers.replace(/^01/, "");
    }

    // Limiter à 10 chiffres max (format Bénin moderne)
    numbers = numbers.substring(0, 10);

    // Formatage avec espaces
    let formatted = numbers.replace(
      /^(\d{2})(\d{2})(\d{2})(\d{2})(\d{0,2})$/,
      function(match, g1, g2, g3, g4, g5) {
        return [g1, g2, g3, g4, g5].filter(Boolean).join(" ");
      }
    );

    input.value = formatted;
  });

  form.addEventListener("submit", function (e) {

    let rawNumber = input.value.replace(/\s/g, "");
    let fullNumber = "+229" + rawNumber;

    if (rawNumber.length !== 10) {
      e.preventDefault();
      input.classList.add("is-invalid");
      return false;
    }

    document.querySelector("#full_phone").value = fullNumber;
  });

});
</script>

  </body>
</html>
